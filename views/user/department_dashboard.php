<?php
// require_once '../../core/AuthMiddleware.php';
$pageTitle = 'Dashboard แผนก';
include '../includes/header.php';
?>

<style>
    .dept-grid-5x5 {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 1.25rem;
    }
    @media (max-width: 1024px) {
        .dept-grid-5x5 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .dept-grid-5x5 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    .dept-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1.25rem 1rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        min-height: 165px;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .dept-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }
    .dept-icon-box {
        width: 58px;
        height: 58px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.85rem;
        transition: transform 0.2s ease;
    }
    .dept-card:hover .dept-icon-box {
        transform: scale(1.08);
    }
</style>

<div class="p-6 max-w-7xl w-full mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard แผนก</h1>
            <p class="text-sm text-slate-500 mt-1">เลือกแผนกที่ต้องการเพื่อดูภาพรวมข้อมูลและแดชบอร์ดประจำแผนก</p>
        </div>

        <div class="relative w-full sm:w-72">
            <input type="text" id="deptSearchInput" placeholder="ค้นหาชื่อแผนก..."
                class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>

    <div id="deptDashboardGrid" class="dept-grid-5x5">
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #94a3b8;">
            กำลังโหลดข้อมูลแผนก...
        </div>
    </div>
</div>

<script>
(function() {
    const svgIcons = {
        robot:    `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>`,
        truck:    `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>`,
        printer:  `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>`,
        check:    `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>`,
        shield:   `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>`,
        calendar: `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>`,
        conveyor: `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>`,
        factory:  `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>`,
        wrench:   `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>`,
        calc:     `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>`,
        users:    `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>`,
        laptop:   `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>`,
        box:      `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>`,
        chart:    `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>`,
        cart:     `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>`,
        building: `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>`
    };

    const deptMatchers = [
        { match: ['factory', 'automation'], svg: svgIcons.robot,    bg: '#eef2ff', color: '#4f46e5' },
        { match: ['shipment', 'logistic'],  svg: svgIcons.truck,    bg: '#e0f2fe', color: '#0284c7' },
        { match: ['rwp', 'warehouse', 'store'], svg: svgIcons.box,  bg: '#fef3c7', color: '#d97706' },
        { match: ['ricoh', 'print'],        svg: svgIcons.printer,  bg: '#f3e8ff', color: '#7c3aed' },
        { match: ['qc'],                    svg: svgIcons.check,    bg: '#ccfbf1', color: '#0d9488' },
        { match: ['qa'],                    svg: svgIcons.shield,   bg: '#cffafe', color: '#0891b2' },
        { match: ['planing', 'planning'],   svg: svgIcons.calendar, bg: '#dbeafe', color: '#2563eb' },
        { match: ['production line'],       svg: svgIcons.conveyor, bg: '#ffedd5', color: '#ea580c' },
        { match: ['production', 'pd'],      svg: svgIcons.factory,  bg: '#fef9c3', color: '#ca8a04' },
        { match: ['ppd'],                   svg: svgIcons.chart,    bg: '#ffe4e6', color: '#e11d48' },
        { match: ['maintenance', 'me', 'eng'], svg: svgIcons.wrench, bg: '#ffedd5', color: '#c2410c' },
        { match: ['accounting', 'finance'], svg: svgIcons.calc,     bg: '#d1fae5', color: '#059669' },
        { match: ['hr', 'hrd', 'admin'],    svg: svgIcons.users,    bg: '#fce7f3', color: '#db2777' },
        { match: ['it', 'cec', 'mis'],      svg: svgIcons.laptop,   bg: '#e0e7ff', color: '#4338ca' },
        { match: ['purchase', 'buy'],       svg: svgIcons.cart,     bg: '#ecfccb', color: '#65a30d' },
        { match: ['sale', 'market'],        svg: svgIcons.chart,    bg: '#dbeafe', color: '#1d4ed8' }
    ];

    function getDeptVisual(name) {
        const lower = (name || '').toLowerCase().trim();
        for (const item of deptMatchers) {
            if (item.match.some(k => lower.includes(k))) return item;
        }
        return { svg: svgIcons.building, bg: '#f1f5f9', color: '#475569' };
    }

    let deptList = [];

    function renderGrid(list) {
        const grid = document.getElementById('deptDashboardGrid');
        if (!grid) return;

        if (!list.length) {
            grid.innerHTML = `<div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #94a3b8;">ไม่พบข้อมูลแผนก</div>`;
            return;
        }

        grid.innerHTML = list.slice(0, 25).map(dept => {
            const name = dept.name || dept.department_name || 'ไม่ระบุชื่อ';
            const visual = getDeptVisual(name);
            const targetUrl = dept.dashboard_url || `directory.php?department_id=${dept.id}`;

            return `
                <a href="${targetUrl}" class="dept-card">
                    <div class="dept-icon-box" style="background-color: ${visual.bg}; color: ${visual.color};">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            ${visual.svg}
                        </svg>
                    </div>
                    <div style="font-weight: 600; color: #1e293b; font-size: 0.9rem; line-height: 1.3; margin-bottom: 0.25rem;">
                        ${name}
                    </div>
                    <div style="font-size: 0.75rem; color: #94a3b8;">คลิกเพื่อดูข้อมูล</div>
                </a>
            `;
        }).join('');
    }

    async function initDeptDashboard() {
        const grid = document.getElementById('deptDashboardGrid');
        const searchInput = document.getElementById('deptSearchInput');

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const keyword = e.target.value.toLowerCase();
                const filtered = deptList.filter(d =>
                    (d.name || d.department_name || '').toLowerCase().includes(keyword)
                );
                renderGrid(filtered);
            });
        }

        try {
            const res = await fetch('../../api/departments/read.php', { credentials: 'same-origin' });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const json = await res.json();
            deptList = Array.isArray(json) ? json : (json.data || json.departments || []);
            renderGrid(deptList);
        } catch (err) {
            console.error('โหลดข้อมูลแผนกไม่สำเร็จ:', err);
            if (grid) {
                grid.innerHTML = `
                    <div style="grid-column: 1 / -1; text-align: center; padding: 2rem; color: #ef4444; background: #fef2f2; border-radius: 1rem;">
                        ไม่สามารถโหลดรายชื่อแผนกได้ (${err.message})
                    </div>`;
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDeptDashboard);
    } else {
        initDeptDashboard();
    }
})();
</script>