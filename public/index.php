<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>财务系统</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f6fa; }
        .header { background: #fff; padding: 15px 30px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .logo { width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: bold; font-size: 20px; }
        .title { font-size: 20px; font-weight: 600; color: #333; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .filters { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 20px; display: flex; gap: 20px; flex-wrap: wrap; align-items: flex-end; }
        .filter-group { display: flex; flex-direction: column; gap: 6px; }
        .filter-group label { font-size: 12px; color: #666; font-weight: 500; }
        .month-select { display: flex; gap: 0; align-items: center; }
        .filter-group select { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; outline: none; background: #fff; cursor: pointer; color: #333; appearance: none; -webkit-appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 8px center; padding-right: 28px; }
        .filter-group select:hover { border-color: #999; }
        .filter-group select:focus { border-color: #667eea; }
        .month-select select:first-of-type { border-radius: 4px 0 0 4px; }
        .month-select select:last-of-type { border-radius: 0 4px 4px 0; border-left: none; }
        .app-select { min-width: 120px; border-radius: 4px !important; }
        .btn { padding: 8px 24px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; transition: all 0.2s; }
        .btn:hover { opacity: 0.9; }
        table { width: 100%; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-collapse: collapse; table-layout: fixed; }
        th, td { padding: 15px 20px; text-align: left; width: 20%; }
        th { background: #f8f9fa; font-weight: 600; color: #333; font-size: 14px; }
        th:first-child { width: 15%; }
        th:last-child { width: 20%; }
        td { border-top: 1px solid #f0f0f0; color: #666; font-size: 14px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        tr:hover td { background: #fafafa; }
        .empty { text-align: center; padding: 40px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">财</div>
        <div class="title">财务系统</div>
    </div>
    <div class="container">
        <div class="filters">
            <div class="filter-group">
                <label>开始月份</label>
                <div class="month-select">
                    <select id="startYear"></select>
                    <select id="startMonth"></select>
                </div>
            </div>
            <div class="filter-group">
                <label>结束月份</label>
                <div class="month-select">
                    <select id="endYear"></select>
                    <select id="endMonth"></select>
                </div>
            </div>
            <div class="filter-group">
                <label>应用</label>
                <select id="appSelect" class="app-select">
                    <option value="">全部应用</option>
                </select>
            </div>
            <button class="btn" onclick="loadData()">筛选</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>时间</th>
                    <th>应用</th>
                    <th>广告欠款</th>
                    <th>收益扣除</th>
                    <th>剩余欠款</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <tr><td colspan="5" class="empty">加载中...</td></tr>
            </tbody>
        </table>
    </div>
    <script>
        const now = new Date();
        const currentYear = now.getFullYear();

        function initYearSelect(id) {
            let options = '';
            for (let y = currentYear; y >= currentYear - 2; y--) {
                options += '<option value="' + y + '">' + y + '</option>';
            }
            document.getElementById(id).innerHTML = options;
        }

        function initMonthSelect(id) {
            let options = '<option value="01">1</option><option value="02">2</option><option value="03">3</option><option value="04">4</option><option value="05">5</option><option value="06">6</option><option value="07">7</option><option value="08">8</option><option value="09">9</option><option value="10">10</option><option value="11">11</option><option value="12">12</option>';
            document.getElementById(id).innerHTML = options;
        }

        function getLastMonth() {
            const month = now.getMonth();
            if (month === 0) return { year: currentYear - 1, month: 12 };
            return { year: currentYear, month: month };
        }

        async function loadApps() {
            try {
                const res = await fetch('api/apps.php');
                const data = await res.json();
                const select = document.getElementById('appSelect');
                data.forEach(app => {
                    const opt = document.createElement('option');
                    opt.value = app.id;
                    opt.textContent = app.app_name;
                    select.appendChild(opt);
                });
            } catch (e) { console.error(e); }
        }

        async function loadData() {
            const startYear = document.getElementById('startYear').value;
            const startMonth = document.getElementById('startMonth').value;
            const endYear = document.getElementById('endYear').value;
            const endMonth = document.getElementById('endMonth').value;
            const appId = document.getElementById('appSelect').value;
            let url = 'api/finance.php?';
            if (startYear && startMonth) {
                url += 'start_time=' + Math.floor(new Date(startYear, startMonth - 1, 1).getTime() / 1000) + '&';
            }
            if (endYear && endMonth) {
                const lastDay = new Date(endYear, endMonth, 0).getDate();
                url += 'end_time=' + (Math.floor(new Date(endYear, endMonth - 1, lastDay).getTime() / 1000) + 86399) + '&';
            }
            if (appId) url += 'app_id=' + appId;
            try {
                const res = await fetch(url);
                const data = await res.json();
                const tbody = document.getElementById('tableBody');
                if (!data.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="empty">暂无数据</td></tr>';
                    return;
                }
                tbody.innerHTML = data.map(r => '<tr><td>' + r.time + '</td><td>' + r.app_name + '</td><td>' + r.ad_debt.toFixed(2) + '</td><td>' + r.revenue_deduct.toFixed(2) + '</td><td>' + r.balance.toFixed(2) + '</td></tr>').join('');
            } catch (e) { console.error(e); }
        }

        initYearSelect('startYear');
        initYearSelect('endYear');
        initMonthSelect('startMonth');
        initMonthSelect('endMonth');

        const lastMonth = getLastMonth();
        document.getElementById('startYear').value = lastMonth.year;
        document.getElementById('startMonth').value = String(lastMonth.month).padStart(2, '0');
        document.getElementById('endYear').value = lastMonth.year;
        document.getElementById('endMonth').value = String(lastMonth.month).padStart(2, '0');

        loadApps();
        loadData();
    </script>
</body>
</html>
