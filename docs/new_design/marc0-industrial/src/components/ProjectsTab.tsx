/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState } from 'react';
import {
  Plus,
  Clock,
  AlertTriangle,
  History,
  CheckCircle2,
  X,
  ArrowRight
} from 'lucide-react';
import { Project } from '../types';
import { AVATARS } from '../data';

interface ProjectsTabProps {
  projects: Project[];
  setProjects: React.Dispatch<React.SetStateAction<Project[]>>;
  addActivity: (activity: any) => void;
  searchQuery: string;
}

const STAGES = ['Measurement', 'Design', 'Presentation', 'Revision', 'Approved'] as const;

export default function ProjectsTab({
  projects,
  setProjects,
  addActivity,
  searchQuery
}: ProjectsTabProps) {
  const [showAddModal, setShowAddModal] = useState(false);
  const [showDetailModal, setShowDetailModal] = useState(false);
  const [selectedProject, setSelectedProject] = useState<Project | null>(null);

  // New Project Form State
  const [newId, setNewId] = useState('');
  const [newTitle, setNewTitle] = useState('');
  const [newClient, setNewClient] = useState('');
  const [newStage, setNewStage] = useState<typeof STAGES[number]>('Measurement');
  const [newVersion, setNewVersion] = useState('v1');
  const [newDue, setNewDue] = useState('Due in 5 days');
  const [newOverdue, setNewOverdue] = useState(false);
  const [newHasHistory, setNewHasHistory] = useState(false);
  const [newNotes, setNewNotes] = useState('');

  // Selected details state
  const [detailNotes, setDetailNotes] = useState('');
  const [detailStage, setDetailStage] = useState<typeof STAGES[number]>('Measurement');
  const [detailVersion, setDetailVersion] = useState('v1');

  // Filter projects by search query
  const filteredProjects = projects.filter((p) => {
    if (!searchQuery) return true;
    const query = searchQuery.toLowerCase();
    return (
      p.title.toLowerCase().includes(query) ||
      p.id.toLowerCase().includes(query) ||
      p.client.toLowerCase().includes(query) ||
      p.stage.toLowerCase().includes(query) ||
      (p.currentActivity && p.currentActivity.toLowerCase().includes(query))
    );
  });

  // Handle Create New Kanban card
  const handleCreateProject = (e: React.FormEvent) => {
    e.preventDefault();
    if (!newTitle.trim() || !newClient.trim()) return;

    // Auto-generate project code style
    const code = newId.trim() ? `PRJ-${newId.replace('PRJ-', '')}` : `PRJ-${Math.floor(1000 + Math.random() * 9000)}`;

    const newProj: Project = {
      id: code,
      title: newTitle.trim(),
      client: newClient.trim(),
      stage: newStage,
      version: newVersion,
      dueDateDesc: newDue,
      overdue: newOverdue,
      progress: newStage === 'Design' ? 30 : null,
      currentActivity: newStage === 'Design' ? 'Initial Draft' : newStage === 'Approved' ? 'Sent to Production' : null,
      hasHistory: newHasHistory,
      notes: newNotes.trim() || 'No additional custom notes specified.',
      assigneeAvatar: newStage === 'Design' ? AVATARS.designer : undefined
    };

    setProjects((prev) => [...prev, newProj]);
    addActivity({
      projectCode: code,
      text: `Created project ${code} (${newTitle}) in stage: ${newStage}`,
      user: 'Sarah J.',
      type: 'success'
    });

    // Reset fields
    setNewId('');
    setNewTitle('');
    setNewClient('');
    setNewStage('Measurement');
    setNewVersion('v1');
    setNewDue('Due in 5 days');
    setNewOverdue(false);
    setNewHasHistory(false);
    setNewNotes('');

    setShowAddModal(false);
  };

  // Click handler to launch board detail HUD
  const handleOpenDetail = (proj: Project) => {
    setSelectedProject(proj);
    setDetailNotes(proj.notes || '');
    setDetailStage(proj.stage);
    setDetailVersion(proj.version);
    setShowDetailModal(true);
  };

  // Submit edits on detailed HUD
  const handleSaveDetails = (e: React.FormEvent) => {
    e.preventDefault();
    if (!selectedProject) return;

    const oldStage = selectedProject.stage;

    setProjects((prev) =>
      prev.map((p) => {
        if (p.id === selectedProject.id) {
          const isDesign = detailStage === 'Design';
          const isApproved = detailStage === 'Approved';
          return {
            ...p,
            notes: detailNotes,
            stage: detailStage,
            version: detailVersion,
            progress: isDesign ? (p.progress ? p.progress : 50) : null,
            currentActivity: isDesign ? (p.currentActivity ? p.currentActivity : 'Drafting') : isApproved ? 'Sent to Production' : null,
            assigneeAvatar: isDesign ? AVATARS.designer : p.assigneeAvatar,
            dueDateDesc: isApproved ? 'Completed' : p.dueDateDesc,
            overdue: isApproved ? false : p.overdue
          };
        }
        return p;
      })
    );

    // If stage changed, log activity
    if (oldStage !== detailStage) {
      addActivity({
        projectCode: selectedProject.id,
        text: `Moved Project ${selectedProject.id} from ${oldStage} layout to ${detailStage}`,
        user: 'Sarah J.',
        type: 'info'
      });
    }

    setShowDetailModal(false);
    setSelectedProject(null);
  };

  const handleDeleteProject = (projId: string) => {
    if (confirm(`Archive project ${projId} from active workflows?`)) {
      setProjects((prev) => prev.filter((p) => p.id !== projId));
      addActivity({
        text: `Archived project code ${projId}`,
        user: 'Admin System',
        type: 'update'
      });
      setShowDetailModal(false);
      setSelectedProject(null);
    }
  };

  return (
    <div className="flex flex-col gap-5 w-full h-full animate-fade-in text-slate-100">
      {/* Header Controls */}
      <div className="flex justify-between items-center pb-4 border-b border-white/10">
        <div>
          <h2 className="text-xl md:text-2xl font-bold text-white tracking-tight">Active Projects</h2>
          <p className="text-xs text-slate-400 mt-0.5">
            Manage versioned workflows across all fabrication and review stages.
          </p>
        </div>
        <button
          onClick={() => setShowAddModal(true)}
          className="bg-gradient-to-tr from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white px-4 py-2.5 rounded-xl font-mono text-xs font-bold flex items-center gap-1.5 transition-all shadow-lg border border-white/15 cursor-pointer"
        >
          <Plus className="h-4 w-4 text-white animate-pulse" />
          <span>Create New Project</span>
        </button>
      </div>

      {/* Kanban Stages Container */}
      <div className="flex-1 overflow-x-auto min-h-[500px] py-1 pb-4">
        <div className="flex gap-4 h-full min-w-[1200px]">
          {STAGES.map((colName) => {
            const stageProjects = filteredProjects.filter((p) => p.stage === colName);
            return (
              <div
                key={colName}
                className="w-80 flex flex-col bg-slate-950/20 backdrop-blur-xl rounded-2xl border border-white/5 shrink-0"
              >
                {/* Column Banner */}
                <div className="p-3.5 bg-white/5 border-b border-white/10 rounded-t-2xl flex justify-between items-center shrink-0">
                  <span className="text-xs font-bold font-mono text-slate-200 tracking-wide uppercase">
                    {colName}
                  </span>
                  <span className="text-[10px] font-mono font-bold bg-white/10 text-slate-300 border border-white/5 px-2 py-0.5 rounded-full">
                    {stageProjects.length}
                  </span>
                </div>

                {/* Column Stage Body Cards */}
                <div className="flex-grow p-2.5 flex flex-col gap-2.5 overflow-y-auto max-h-[460px] custom-scrollbar">
                  {stageProjects.length === 0 ? (
                    <div className="flex-grow py-12 flex flex-col items-center justify-center text-center opacity-30">
                      <CheckCircle2 className="h-6 w-6 text-slate-400 mb-1" />
                      <p className="text-[10px] font-mono">Column Empty</p>
                    </div>
                  ) : (
                    stageProjects.map((proj) => {
                      const isOverdue = proj.overdue;
                      const hasProgress = proj.progress !== null;
                      const isApproved = proj.stage === 'Approved';

                      return (
                        <div
                          key={proj.id}
                          onClick={() => handleOpenDetail(proj)}
                          className={`glass glass-interactive text-left p-4 rounded-xl flex flex-col cursor-pointer transition-all relative group ${
                            isApproved ? 'opacity-70' : ''
                          }`}
                        >
                          {/* Accent bar for multiple levels */}
                          {proj.hasHistory && (
                            <div className="absolute right-0 top-0 w-1.5 h-full bg-indigo-500 opacity-60 rounded-r-xl" />
                          )}

                          {/* Card Top Row */}
                          <div className="flex justify-between items-start mb-2.5">
                            <span className="font-mono text-[9px] font-bold text-slate-400">
                              {proj.id}
                            </span>
                            <div className="flex items-center gap-1.5">
                              {proj.hasHistory && (
                                <History
                                  className="h-3 w-3 text-indigo-400"
                                  title="Multiple Versions Available"
                                />
                              )}
                              <span
                                className={`text-[9px] font-mono font-bold px-1.5 py-0.5 rounded leading-none ${
                                  isApproved
                                    ? 'bg-white/10 text-slate-400'
                                    : 'bg-indigo-500/20 text-indigo-200 border border-indigo-500/30'
                                }`}
                              >
                                {proj.version}
                              </span>
                            </div>
                          </div>

                          {/* Detail titles */}
                          <h4
                            className={`text-xs font-bold text-white leading-snug tracking-tight truncate ${
                              isApproved ? 'line-through text-slate-400' : ''
                            }`}
                          >
                            {proj.title}
                          </h4>
                          <p className="text-[10px] text-slate-400 truncate mb-4">{proj.client}</p>

                          {/* Optional progress bar */}
                          {hasProgress && (
                            <div className="w-full bg-white/5 border border-white/5 h-1.5 rounded-full mb-3.5 relative overflow-hidden">
                              <div
                                className="bg-gradient-to-r from-indigo-500 to-cyan-400 h-1.5 rounded-full"
                                style={{ width: `${proj.progress}%` }}
                              />
                            </div>
                          )}

                          {/* Due date and status indicators */}
                          <div className="flex justify-between items-center mt-auto">
                            {/* Action labels */}
                            <div className="flex items-center gap-1 text-[10px] font-mono transition-colors">
                              {isOverdue ? (
                                <>
                                  <AlertTriangle className="h-3.5 w-3.5 text-rose-400 shrink-0 animate-pulse" />
                                  <span className="text-rose-400 font-bold">Overdue</span>
                                </>
                              ) : isApproved ? (
                                <>
                                  <CheckCircle2 className="h-3.5 w-3.5 text-emerald-400 shrink-0" />
                                  <span className="text-emerald-400 font-bold">Completed</span>
                                </>
                              ) : (
                                <>
                                  <Clock className="h-3.5 w-3.5 text-slate-400 shrink-0" />
                                  <span className="text-slate-400 truncate">{proj.dueDateDesc}</span>
                                </>
                              )}
                            </div>

                            {/* Assignee Avatar */}
                            {proj.assigneeAvatar ? (
                              <img
                                src={proj.assigneeAvatar}
                                alt="Assignee Profile"
                                referrerPolicy="no-referrer"
                                className="w-5.5 h-5.5 rounded-full border border-white/15 shrink-0"
                              />
                            ) : proj.currentActivity && !isApproved ? (
                              <span className="text-[9px] font-mono bg-white/5 border border-white/5 text-slate-300 px-1.5 py-0.5 rounded-lg">
                                {proj.currentActivity}
                              </span>
                            ) : null}
                          </div>
                        </div>
                      );
                    })
                  )}
                </div>
              </div>
            );
          })}
        </div>
      </div>

      {/* MODAL: CREATE NEW KANBAN PROJECT CARD */}
      {showAddModal && (
        <div className="fixed inset-0 bg-slate-950/60 backdrop-blur-md flex items-center justify-center z-50 p-4">
          <div className="glass-heavy border border-white/12 rounded-2xl p-6 shadow-2xl max-w-md w-full relative text-left">
            <button
              onClick={() => setShowAddModal(false)}
              className="absolute top-4 right-4 text-slate-400 hover:text-white cursor-pointer"
            >
              <X className="h-5 w-5" />
            </button>

            <div className="mb-4">
              <h3 className="text-sm font-bold text-white tracking-tight">
                Insert New Active Project
              </h3>
              <p className="text-xs text-slate-400">
                Register a layout project file and appoint an workspace workflow.
              </p>
            </div>

            <form onSubmit={handleCreateProject} className="flex flex-col gap-3">
              {/* Optional Code override */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Project reference Code (optional)
                </label>
                <input
                  type="text"
                  placeholder="e.g. 1045 or PRJ-1045"
                  value={newId}
                  onChange={(e) => setNewId(e.target.value)}
                  className="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none"
                />
              </div>

              {/* Title Name */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Project Title
                </label>
                <input
                  type="text"
                  required
                  placeholder="e.g. Smith Residence or Loft Paneling"
                  value={newTitle}
                  onChange={(e) => setNewTitle(e.target.value)}
                  className="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none"
                />
              </div>

              {/* Client specifications */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Workflow Segment / Item Specialty
                </label>
                <input
                  type="text"
                  required
                  placeholder="e.g. Kitchen Cabinetry or Granite Countertop"
                  value={newClient}
                  onChange={(e) => setNewClient(e.target.value)}
                  className="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none"
                />
              </div>

              {/* Grid Column select option */}
              <div className="grid grid-cols-2 gap-2">
                <div className="flex flex-col gap-1 text-left">
                  <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                    Initial Stage
                  </label>
                  <select
                    value={newStage}
                    onChange={(e) => setNewStage(e.target.value as any)}
                    className="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none"
                  >
                    {STAGES.map((s) => (
                      <option className="bg-[#111424]" key={s} value={s}>
                        {s}
                      </option>
                    ))}
                  </select>
                </div>

                <div className="flex flex-col gap-1 text-left">
                  <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                    Initial Version
                  </label>
                  <select
                    value={newVersion}
                    onChange={(e) => setNewVersion(e.target.value)}
                    className="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none"
                  >
                    <option className="bg-[#111424]" value="v1">v1</option>
                    <option className="bg-[#111424]" value="v2">v2</option>
                    <option className="bg-[#111424]" value="v3">v3</option>
                  </select>
                </div>
              </div>

              {/* Expected due date limit description */}
              <div className="grid grid-cols-2 gap-2">
                <div className="flex flex-col gap-1 text-left">
                  <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                    Timeframe Label
                  </label>
                  <input
                    type="text"
                    required
                    placeholder="e.g. Due in 2 days or Client Mtg: Mon"
                    value={newDue}
                    onChange={(e) => setNewDue(e.target.value)}
                    className="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none"
                  />
                </div>

                {/* Overdue alert indicator */}
                <div className="flex items-center gap-2 pl-2 pt-4 text-left">
                  <input
                    type="checkbox"
                    id="overdue"
                    checked={newOverdue}
                    onChange={(e) => setNewOverdue(e.target.checked)}
                    className="rounded border-white/10 text-rose-500 focus:ring-rose-500 h-4 w-4"
                  />
                  <label htmlFor="overdue" className="text-xs font-mono font-bold text-rose-400 cursor-pointer select-none">
                    Overdue alert?
                  </label>
                </div>
              </div>

              {/* Version History indicators */}
              <div className="flex items-center gap-2 py-1 text-left">
                <input
                  type="checkbox"
                  id="hasHistory"
                  checked={newHasHistory}
                  onChange={(e) => setNewHasHistory(e.target.checked)}
                  className="rounded border-white/10 text-indigo-500 focus:ring-indigo-500 h-4 w-4"
                />
                <label htmlFor="hasHistory" className="text-xs font-semibold text-indigo-300 cursor-pointer select-none">
                  Check to flag multiple versions available
                </label>
              </div>

              {/* Brief details text */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Project Notes & Details
                </label>
                <textarea
                  placeholder="Enter specifications, wood types, cutting sizes..."
                  value={newNotes}
                  onChange={(e) => setNewNotes(e.target.value)}
                  rows={2}
                  className="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none resize-none"
                />
              </div>

              <div className="flex justify-end gap-2 pt-3 border-t border-white/10 mt-2">
                <button
                  type="button"
                  onClick={() => setShowAddModal(false)}
                  className="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer shadow-lg"
                >
                  Create Card
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* DETAILED PROJECT MANAGER HUD MODAL */}
      {showDetailModal && selectedProject && (
        <div className="fixed inset-0 bg-slate-950/60 backdrop-blur-md flex items-center justify-center z-50 p-4">
          <div className="glass-heavy border border-white/12 rounded-2xl p-6 shadow-2xl max-w-md w-full relative text-left">
            {/* Close */}
            <button
              onClick={() => {
                setShowDetailModal(false);
                setSelectedProject(null);
              }}
              className="absolute top-4 right-4 text-slate-400 hover:text-white cursor-pointer"
            >
              <X className="h-5 w-5" />
            </button>

            {/* Header with metadata */}
            <div className="mb-4 text-left">
              <span className="font-mono text-[10px] bg-white/10 px-2 py-1 rounded-lg text-slate-300 font-bold border border-white/5">
                {selectedProject.id}
              </span>
              <h3 className="text-base font-bold text-white tracking-tight mt-2.5">
                {selectedProject.title}
              </h3>
              <p className="text-xs text-slate-400 leading-tight">Client: {selectedProject.client}</p>
            </div>

            {/* Form */}
            <form onSubmit={handleSaveDetails} className="flex flex-col gap-4">
              {/* Move Stage Selector */}
              <div className="flex flex-col gap-1 text-left bg-white/5 p-3.5 rounded-xl border border-white/10">
                <label className="font-mono text-[9px] font-bold text-indigo-300 uppercase tracking-wide flex items-center gap-1">
                  <ArrowRight className="h-3 w-3 text-indigo-400 animate-pulse" />
                  <span>Workflow Progress Stage</span>
                </label>
                <select
                  value={detailStage}
                  onChange={(e) => setDetailStage(e.target.value as any)}
                  className="bg-white/5 border border-white/10 rounded-xl px-2.5 py-1.5 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none mt-1 appearance-none"
                >
                  {STAGES.map((s) => (
                    <option className="bg-[#111424]" key={s} value={s}>
                      {s}
                    </option>
                  ))}
                </select>
                <p className="text-[10px] text-slate-400 font-mono mt-2 pt-2 border-t border-white/10 border-dashed">
                  Moving cards records real time events in the tracking feed.
                </p>
              </div>

              {/* Version selector option */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Current Active Layout Version
                </label>
                <select
                  value={detailVersion}
                  onChange={(e) => setDetailVersion(e.target.value)}
                  className="bg-white/5 border border-white/10 rounded-xl px-2 py-1.5 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none"
                >
                  <option className="bg-[#111424]" value="v1">v1 (Initial dimensions)</option>
                  <option className="bg-[#111424]" value="v2">v2 (QA review revision)</option>
                  <option className="bg-[#111424]" value="v3">v3 (Client review adjustment)</option>
                </select>
              </div>

              {/* Interactive comment note sheet */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Technical workshop comments / logs
                </label>
                <textarea
                  value={detailNotes}
                  onChange={(e) => setDetailNotes(e.target.value)}
                  rows={3}
                  className="bg-white/5 border border-white/10 rounded-xl p-2.5 text-xs text-white focus:ring-1 focus:ring-indigo-400 focus:outline-none resize-none font-sans"
                  placeholder="Dimensions validation logs, raw block indexes..."
                />
              </div>

              {/* Interactive buttons */}
              <div className="flex justify-between items-center pt-3 border-t border-white/10 mt-2">
                <button
                  type="button"
                  onClick={() => handleDeleteProject(selectedProject.id)}
                  className="text-rose-400 hover:text-rose-300 font-mono text-xs font-bold leading-tight uppercase outline-none transition-all cursor-pointer"
                >
                  Archive
                </button>

                <div className="flex gap-2">
                  <button
                    type="button"
                    onClick={() => {
                      setShowDetailModal(false);
                      setSelectedProject(null);
                    }}
                    className="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer"
                  >
                    Cancel
                  </button>
                  <button
                    type="submit"
                    className="px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer shadow-lg"
                  >
                    Save Changes
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
