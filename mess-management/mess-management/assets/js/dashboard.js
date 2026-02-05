// ==================== Dashboard.js - Dashboard Specific Functions ==================== 

document.addEventListener('DOMContentLoaded', function() {
    initDashboardStats();
    initTableFiltering();
    initCharts();
    initTabHandling();
});

// ==================== Dashboard Statistics Update ==================== 
function initDashboardStats() {
    // Animate stat boxes on load
    const statBoxes = document.querySelectorAll('.dashboard-card, .stat-item');
    
    statBoxes.forEach((box, index) => {
        box.style.animation = `fadeIn 0.5s ease ${index * 0.1}s forwards`;
        box.style.opacity = '0';
    });
    
    // Update counters with animation
    updateStatCounters();
}

function updateStatCounters() {
    const counters = document.querySelectorAll('.dashboard-card-value, .stat-value');
    
    counters.forEach(counter => {
        const finalValue = parseInt(counter.textContent);
        
        if (!isNaN(finalValue)) {
            let currentValue = 0;
            const increment = Math.ceil(finalValue / 20);
            
            const interval = setInterval(() => {
                currentValue += increment;
                
                if (currentValue >= finalValue) {
                    currentValue = finalValue;
                    clearInterval(interval);
                }
                
                counter.textContent = currentValue;
            }, 30);
        }
    });
}

// ==================== Table Filtering & Searching ==================== 
function initTableFiltering() {
    const searchInputs = document.querySelectorAll('[data-table-search]');
    
    searchInputs.forEach(input => {
        input.addEventListener('keyup', function() {
            const tableId = this.getAttribute('data-table-search');
            filterTableBySearch(tableId, this.value);
        });
    });
    
    // Column sorting
    const sortHeaders = document.querySelectorAll('[data-sort]');
    sortHeaders.forEach(header => {
        header.style.cursor = 'pointer';
        header.addEventListener('click', function() {
            const tableId = this.getAttribute('data-table');
            const columnIndex = Array.from(this.parentNode.children).indexOf(this);
            const order = this.getAttribute('data-order') === 'asc' ? 'desc' : 'asc';
            
            sortTableByColumn(tableId, columnIndex, order);
            
            // Update sort indicator
            this.parentNode.querySelectorAll('[data-sort]').forEach(h => {
                h.removeAttribute('data-order');
            });
            this.setAttribute('data-order', order);
        });
    });
}

function filterTableBySearch(tableId, searchValue) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const rows = table.querySelectorAll('tbody tr');
    const searchLower = searchValue.toLowerCase();
    let visibleCount = 0;
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const isVisible = text.includes(searchLower);
        row.style.display = isVisible ? '' : 'none';
        
        if (isVisible) visibleCount++;
    });
    
    // Show "no results" message if needed
    let noResultsRow = table.querySelector('tr.no-results');
    if (visibleCount === 0) {
        if (!noResultsRow) {
            noResultsRow = table.insertRow();
            noResultsRow.className = 'no-results';
            const cell = noResultsRow.insertCell(0);
            cell.colSpan = table.querySelectorAll('thead th').length;
            cell.textContent = 'No records found';
            cell.style.textAlign = 'center';
            cell.style.padding = '20px';
            cell.style.color = '#999';
        }
    } else if (noResultsRow) {
        noResultsRow.remove();
    }
}

function sortTableByColumn(tableId, columnIndex, order = 'asc') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr')).filter(row => !row.classList.contains('no-results'));
    
    rows.sort((a, b) => {
        const aValue = a.cells[columnIndex].textContent.trim();
        const bValue = b.cells[columnIndex].textContent.trim();
        
        // Try to sort as numbers first
        const aNum = parseFloat(aValue);
        const bNum = parseFloat(bValue);
        
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return order === 'asc' ? aNum - bNum : bNum - aNum;
        }
        
        // Fall back to alphabetical sorting
        return order === 'asc' ? 
            aValue.localeCompare(bValue) : 
            bValue.localeCompare(aValue);
    });
    
    rows.forEach(row => tbody.appendChild(row));
}

// ==================== Chart Initialization ==================== 
function initCharts() {
    // Simple bar chart using HTML canvas if available
    const canvases = document.querySelectorAll('[data-chart]');
    
    canvases.forEach(canvas => {
        const chartType = canvas.getAttribute('data-chart');
        const chartData = canvas.getAttribute('data-chart-data');
        
        if (chartType && chartData) {
            try {
                const data = JSON.parse(chartData);
                drawChart(canvas, chartType, data);
            } catch (e) {
                console.error('Invalid chart data', e);
            }
        }
    });
}

function drawChart(canvas, type, data) {
    if (type === 'bar') {
        drawBarChart(canvas, data);
    } else if (type === 'pie') {
        drawPieChart(canvas, data);
    } else if (type === 'line') {
        drawLineChart(canvas, data);
    }
}

function drawBarChart(canvas, data) {
    const ctx = canvas.getContext('2d');
    const width = canvas.width;
    const height = canvas.height;
    const padding = 40;
    
    // Clear canvas
    ctx.fillStyle = 'white';
    ctx.fillRect(0, 0, width, height);
    
    // Draw axes
    ctx.strokeStyle = '#999';
    ctx.beginPath();
    ctx.moveTo(padding, padding);
    ctx.lineTo(padding, height - padding);
    ctx.lineTo(width - padding, height - padding);
    ctx.stroke();
    
    // Find max value
    const maxValue = Math.max(...data.values);
    const barWidth = (width - 2 * padding) / data.labels.length;
    
    // Draw bars
    data.labels.forEach((label, index) => {
        const value = data.values[index];
        const barHeight = (value / maxValue) * (height - 2 * padding);
        const x = padding + index * barWidth + barWidth * 0.1;
        const y = height - padding - barHeight;
        
        ctx.fillStyle = data.colors ? data.colors[index] : '#3498db';
        ctx.fillRect(x, y, barWidth * 0.8, barHeight);
        
        // Draw label
        ctx.fillStyle = '#333';
        ctx.font = '12px Arial';
        ctx.textAlign = 'center';
        ctx.fillText(label, x + barWidth * 0.4, height - padding + 20);
        
        // Draw value
        ctx.fillText(value, x + barWidth * 0.4, y - 10);
    });
}

function drawPieChart(canvas, data) {
    const ctx = canvas.getContext('2d');
    const centerX = canvas.width / 2;
    const centerY = canvas.height / 2;
    const radius = Math.min(centerX, centerY) - 20;
    
    const total = data.values.reduce((a, b) => a + b, 0);
    let startAngle = 0;
    
    data.labels.forEach((label, index) => {
        const sliceAngle = (data.values[index] / total) * 2 * Math.PI;
        
        // Draw slice
        ctx.fillStyle = data.colors ? data.colors[index] : `hsl(${index * 360 / data.labels.length}, 70%, 60%)`;
        ctx.beginPath();
        ctx.moveTo(centerX, centerY);
        ctx.arc(centerX, centerY, radius, startAngle, startAngle + sliceAngle);
        ctx.closePath();
        ctx.fill();
        
        // Draw label
        const labelAngle = startAngle + sliceAngle / 2;
        const labelX = centerX + Math.cos(labelAngle) * (radius * 0.7);
        const labelY = centerY + Math.sin(labelAngle) * (radius * 0.7);
        
        ctx.fillStyle = 'white';
        ctx.font = 'bold 12px Arial';
        ctx.textAlign = 'center';
        ctx.fillText(label, labelX, labelY);
        
        startAngle += sliceAngle;
    });
}

function drawLineChart(canvas, data) {
    const ctx = canvas.getContext('2d');
    const width = canvas.width;
    const height = canvas.height;
    const padding = 40;
    
    // Clear canvas
    ctx.fillStyle = 'white';
    ctx.fillRect(0, 0, width, height);
    
    // Draw grid
    ctx.strokeStyle = '#eee';
    ctx.lineWidth = 1;
    for (let i = 0; i <= 5; i++) {
        const y = padding + (height - 2 * padding) * (i / 5);
        ctx.beginPath();
        ctx.moveTo(padding, y);
        ctx.lineTo(width - padding, y);
        ctx.stroke();
    }
    
    // Draw axes
    ctx.strokeStyle = '#999';
    ctx.lineWidth = 2;
    ctx.beginPath();
    ctx.moveTo(padding, padding);
    ctx.lineTo(padding, height - padding);
    ctx.lineTo(width - padding, height - padding);
    ctx.stroke();
    
    // Find max value
    const maxValue = Math.max(...data.values);
    const pointSpacing = (width - 2 * padding) / (data.labels.length - 1);
    
    // Draw line
    ctx.strokeStyle = data.color || '#3498db';
    ctx.lineWidth = 2;
    ctx.beginPath();
    
    data.labels.forEach((label, index) => {
        const x = padding + index * pointSpacing;
        const y = height - padding - (data.values[index] / maxValue) * (height - 2 * padding);
        
        if (index === 0) {
            ctx.moveTo(x, y);
        } else {
            ctx.lineTo(x, y);
        }
    });
    ctx.stroke();
    
    // Draw points
    ctx.fillStyle = data.color || '#3498db';
    data.labels.forEach((label, index) => {
        const x = padding + index * pointSpacing;
        const y = height - padding - (data.values[index] / maxValue) * (height - 2 * padding);
        
        ctx.beginPath();
        ctx.arc(x, y, 4, 0, 2 * Math.PI);
        ctx.fill();
    });
}

// ==================== Tab Handling ==================== 
function initTabHandling() {
    const tabButtons = document.querySelectorAll('[data-tab-button]');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab-button');
            openTab(tabName);
        });
    });
}

function openTab(tabName) {
    // Hide all tabs
    const tabContents = document.querySelectorAll('[data-tab-content]');
    tabContents.forEach(content => {
        content.classList.remove('active');
    });
    
    // Remove active class from all buttons
    const tabButtons = document.querySelectorAll('[data-tab-button]');
    tabButtons.forEach(button => {
        button.classList.remove('active');
    });
    
    // Show selected tab
    const selectedTab = document.querySelector(`[data-tab-content="${tabName}"]`);
    if (selectedTab) {
        selectedTab.classList.add('active');
    }
    
    // Mark button as active
    const activeButton = document.querySelector(`[data-tab-button="${tabName}"]`);
    if (activeButton) {
        activeButton.classList.add('active');
    }
}

// ==================== Export Functions ==================== 
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        let rowData = [];
        const cells = row.querySelectorAll('th, td');
        
        cells.forEach(cell => {
            // Skip action cells
            if (!cell.querySelector('.btn')) {
                rowData.push('"' + cell.textContent.trim().replace(/"/g, '""') + '"');
            }
        });
        
        if (rowData.length > 0) {
            csv.push(rowData.join(','));
        }
    });
    
    downloadCSV(csv.join('\n'), filename);
}

function downloadCSV(csv, filename) {
    const link = document.createElement('a');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// ==================== Print Function ==================== 
function printPage() {
    window.print();
}

// ==================== Add animation styles ==================== 
const style = document.createElement('style');
style.innerHTML = `
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
    }
    
    .tab-button.active {
        color: var(--secondary-color);
    }
`;
document.head.appendChild(style);
