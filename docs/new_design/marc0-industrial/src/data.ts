/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import { Project, ActivityItem, TransactionLog, InventoryItem } from './types';

// Profile Avatar URLs from Screenshots
export const AVATARS = {
  sarah: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDKCpUNrDNK6OnN5gkGgRaTcpfooPPYHfohCCdclUvUWOCEUV1wrZzfH6NNpbwoG95zSXD0hSZIBrSRPyazGwXyrPZNpM7qYJlEo2iiqscYwoZO-llxjLP-_g3YJoejmchnJMcMauOxFanrywVWUSZ78dTqp7uZZXB-K7muTrdd8QdOFbzyGnva37G1YX6N7cBLQRtBgzIzJxizUSKC90s-vyh0jWI946TnwP_mWRc-_p-UMGhUt1qPmHNBDvuh9HNBGwuOPVHUYJA',
  designer: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBqfcD543_ss3dVTO-YHbvZS6Zr2fSEyEJn9EXCdc7RR8IlXMisrbhp6EKfMdhjn3VTkyT1s5cawv3kbTU9ILoH3zxDzHonCcR6L72JhkL2m9riJkBxwMvFvOWKmvX8l4M3syoGDWBX8yDw6RYeStkBG-SbG3DxierpGF1ipKBkzZSYlIFT0OO19lrS0DOfi2jZ0TzzgM3eHBKNXZpDOmfqi7ZT6EgT7yUa_IqtqAkmNNXCtw7uoB5MAEUsVbhGyC3z1juR-RjoEYA',
  admin: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBRbQBLhMBwp2Bj9xdOFgCgrtrwmn0F4hnCKzYXb4Dgp1Rg_TAQL8vf8n41ZkNow1CmSBNd3sc5T4nSE9U8Nc6XlXcDeXmz6wkEWtHurihlGwwXW0ujBvonp3GghBGg0tuqh1Eh4hsk5P7FSbWTebeP6GA5QRKgRn7Jdcb4O7Wt_4LFEJuVFuespJVOYOQqIniZ3h93LhammaJOR2L08OlO4FLp-0kERpOlIf39AjLPrwP_6mgYIdzorXKFc5Spd04hDHvxTRxxycE'
};

export const initialProjects: Project[] = [
  {
    id: 'PRJ-1042',
    title: 'Smith Residence',
    client: 'Kitchen Cabinetry',
    stage: 'Measurement',
    version: 'v1',
    dueDateDesc: 'Due in 2 days',
    overdue: false,
    progress: null,
    currentActivity: null,
    hasHistory: false,
    notes: 'Awaiting site measurement validation for custom pantry width.'
  },
  {
    id: 'PRJ-1045',
    title: 'Oakwood Estate',
    client: 'Custom Staircase',
    stage: 'Measurement',
    version: 'v2',
    dueDateDesc: 'Overdue',
    overdue: true,
    progress: null,
    currentActivity: null,
    hasHistory: true,
    notes: 'Structural clearance questions on the landing structural support.'
  },
  {
    id: 'PRJ-1038',
    title: 'Downtown Loft',
    client: 'Bathroom Vanity & Stone',
    stage: 'Design',
    version: 'v1',
    dueDateDesc: 'Due next week',
    overdue: false,
    progress: 50,
    currentActivity: 'Drafting',
    assigneeAvatar: AVATARS.designer,
    hasHistory: false,
    notes: 'Sourcing Carrara marble alternatives with high durability.'
  },
  {
    id: 'PRJ-1022',
    title: 'The Beacon Hotel',
    client: 'Lobby Paneling (Cherry)',
    stage: 'Presentation',
    version: 'v3',
    dueDateDesc: 'Client Mtg: Tomorrow',
    overdue: false,
    progress: null,
    currentActivity: null,
    hasHistory: true,
    notes: 'Presentation panels finishes to be showcased: Natural, Smoked, and Satin Lacquer.'
  },
  {
    id: 'PRJ-1015',
    title: 'Villa Nova',
    client: 'Exterior Stonework',
    stage: 'Approved',
    version: 'v2',
    dueDateDesc: 'Completed',
    overdue: false,
    progress: null,
    currentActivity: 'Sent to Production',
    hasHistory: false,
    notes: 'Approved drawings delivered to Cutting Station C. Production slotted.'
  }
];

export const initialActivities: ActivityItem[] = [
  {
    id: 'act-1',
    projectCode: 'PRJ-8902',
    text: 'PRJ-8902 version approved by QA',
    timeDesc: '10 mins ago',
    user: 'Sarah J.',
    type: 'success'
  },
  {
    id: 'act-2',
    projectCode: 'PRJ-8850',
    text: 'BOM updated for PRJ-8850',
    timeDesc: '1 hour ago',
    user: 'Mike T.',
    type: 'update'
  },
  {
    id: 'act-3',
    text: 'Material shortage flagged on Machine C',
    timeDesc: '3 hours ago',
    user: 'System',
    type: 'error'
  },
  {
    id: 'act-4',
    projectCode: 'PRJ-8711',
    text: 'PRJ-8711 version approved by Client',
    timeDesc: 'Yesterday',
    user: 'Alex W.',
    type: 'success'
  },
  {
    id: 'act-5',
    projectCode: 'PRJ-1042',
    text: 'Smith Residence measurement logged',
    timeDesc: '2 days ago',
    user: 'Sarah J.',
    type: 'info'
  }
];

export const initialTransactions: TransactionLog[] = [
  {
    timestamp: '2026-05-23 14:32:01',
    txId: 'TRX-8892-A',
    type: 'Project Settlement',
    userId: 'USR-442',
    tenantOrg: 'Marc0 Fabrication HQ',
    amount: 14500.00
  },
  {
    timestamp: '2026-05-23 11:15:44',
    txId: 'TRX-8891-B',
    type: 'Inventory Purchase',
    userId: 'SYS-AUTO',
    tenantOrg: 'Northside Stone Mill',
    amount: -3240.50
  },
  {
    timestamp: '2026-05-23 09:05:12',
    txId: 'TRX-8890-A',
    type: 'Equipment Maintenance',
    userId: 'USR-109',
    tenantOrg: 'Marc0 Fabrication HQ',
    amount: -850.00
  },
  {
    timestamp: '2026-05-22 16:45:00',
    txId: 'TRX-8889-C',
    type: 'Client Deposit',
    userId: 'USR-002',
    tenantOrg: 'Marc0 Fabrication HQ',
    amount: 25000.00
  },
  {
    timestamp: '2026-05-22 14:20:33',
    txId: 'TRX-8888-B',
    type: 'Logistics Carrier Fee',
    userId: 'SYS-AUTO',
    tenantOrg: 'Northside Stone Mill',
    amount: -1120.00
  },
  {
    timestamp: '2026-05-22 10:00:05',
    txId: 'TRX-8887-A',
    type: 'Project Settlement',
    userId: 'USR-442',
    tenantOrg: 'Marc0 Fabrication HQ',
    amount: 8900.00
  },
  {
    timestamp: '2026-05-21 16:10:00',
    txId: 'TRX-8886-A',
    type: 'Slab Cut Offcut Yield Sale',
    userId: 'USR-442',
    tenantOrg: 'Northside Stone Mill',
    amount: 1450.00
  },
  {
    timestamp: '2026-05-21 12:30:15',
    txId: 'TRX-8885-K',
    type: 'Blade Tooling Hardware',
    userId: 'USR-109',
    tenantOrg: 'Marc0 Fabrication HQ',
    amount: -450.00
  },
  {
    timestamp: '2026-05-20 08:15:00',
    txId: 'TRX-8884-D',
    type: 'Waterjet Service Call',
    userId: 'SYS-AUTO',
    tenantOrg: 'Marc0 Fabrication HQ',
    amount: -1200.00
  },
  {
    timestamp: '2026-05-20 15:45:20',
    txId: 'TRX-8883-Z',
    type: 'Retainer Deposit (PRJ-1045)',
    userId: 'USR-002',
    tenantOrg: 'Marc0 Fabrication HQ',
    amount: 18000.00
  }
];

export const initialInventory: InventoryItem[] = [
  {
    id: 'INV-MDF-18',
    name: 'MDF Ultra-Light 18mm',
    materialType: 'Engineered Wood',
    dimensions: '2750 x 1830 mm',
    quantity: 4,
    unit: 'Sht',
    unitCost: 85.50,
    status: 'Low Stock',
    category: 'Raw Materials'
  },
  {
    id: 'INV-BGG-SL',
    name: 'Black Galaxy Granite Slab',
    materialType: 'Natural Stone',
    dimensions: '3200 x 1600 mm',
    quantity: 12,
    unit: 'Slb',
    unitCost: 450.00,
    status: 'Optimal',
    category: 'Raw Materials'
  },
  {
    id: 'INV-OAK-12',
    name: 'Oak Veneer Plywood 12mm',
    materialType: 'Engineered Wood',
    dimensions: '2440 x 1220 mm',
    quantity: 45,
    unit: 'Sht',
    unitCost: 112.00,
    status: 'Optimal',
    category: 'Raw Materials'
  },
  {
    id: 'INV-CQS-JB',
    name: 'Calacatta Quartz Jumbo Slab',
    materialType: 'Engineered Stone',
    dimensions: '3300 x 1650 mm',
    quantity: 2,
    unit: 'Slb',
    unitCost: 680.00,
    status: 'Critical',
    category: 'Raw Materials'
  },
  {
    id: 'INV-SST-22',
    name: 'Stainless Steel Tubing 2x2',
    materialType: 'Metal',
    dimensions: '6000 mm (Length)',
    quantity: 120,
    unit: 'Pcs',
    unitCost: 45.00,
    status: 'Optimal',
    category: 'Raw Materials'
  },
  // Scraps & Offcuts
  {
    id: 'SCR-MDF-OS-1',
    name: 'MDF Offcut (Corner Trim)',
    materialType: 'Engineered Wood',
    dimensions: '800 x 300 mm',
    quantity: 14,
    unit: 'Pcs',
    unitCost: 12.00,
    status: 'Optimal',
    category: 'Scraps/Offcuts'
  },
  {
    id: 'SCR-BGG-OS-2',
    name: 'Black Galaxy Granite Corner Split',
    materialType: 'Natural Stone',
    dimensions: '1100 x 400 mm',
    quantity: 3,
    unit: 'Pcs',
    unitCost: 95.00,
    status: 'Low Stock',
    category: 'Scraps/Offcuts'
  },
  {
    id: 'SCR-OAK-OS-3',
    name: 'Oak Veneer Strip Leftover',
    materialType: 'Engineered Wood',
    dimensions: '1800 x 150 mm',
    quantity: 32,
    unit: 'Pcs',
    unitCost: 15.00,
    status: 'Optimal',
    category: 'Scraps/Offcuts'
  },
  {
    id: 'SCR-CQS-OS-4',
    name: 'Calacatta Quartz Kitchen Cutout',
    materialType: 'Engineered Stone',
    dimensions: '900 x 600 mm',
    quantity: 1,
    unit: 'Pcs',
    unitCost: 150.00,
    status: 'Critical',
    category: 'Scraps/Offcuts'
  },
  {
    id: 'SCR-SST-OS-5',
    name: 'Stainless Tubing Short Ends',
    materialType: 'Metal',
    dimensions: '450 mm',
    quantity: 278,
    unit: 'Pcs',
    unitCost: 5.00,
    status: 'Optimal',
    category: 'Scraps/Offcuts'
  }
];
