// assets/js/chart.js
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('priorityChart');
    if (!canvas) return;
    
    // Simple canvas pie chart
    const ctx = canvas.getContext('2d');
    canvas.width = 300;
    canvas.height = 300;
    
    const data = [
        { label: 'High', value: priorityData.high || 0, color: '#ef4444' },
        { label: 'Medium', value: priorityData.medium || 0, color: '#f59e0b' },
        { label: 'Low', value: priorityData.low || 0, color: '#10b981' }
    ];
    
    const total = data.reduce((sum, item) => sum + item.value, 0);
    
    if (total === 0) {
        ctx.fillStyle = '#94a3b8';
        ctx.font = '16px sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('No tasks yet', 150, 150);
        return;
    }
    
    let startAngle = -Math.PI / 2;
    
    data.forEach(item => {
        const sliceAngle = (item.value / total) * 2 * Math.PI;
        
        ctx.beginPath();
        ctx.arc(150, 150, 100, startAngle, startAngle + sliceAngle);
        ctx.lineTo(150, 150);
        ctx.fillStyle = item.color;
        ctx.fill();
        
        // Draw label
        const labelAngle = startAngle + sliceAngle / 2;
        const labelX = 150 + Math.cos(labelAngle) * 70;
        const labelY = 150 + Math.sin(labelAngle) * 70;
        
        ctx.fillStyle = '#f8fafc';
        ctx.font = '12px sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(item.value, labelX, labelY);
        
        startAngle += sliceAngle;
    });
    
    // Draw legend
    const legendY = 280;
    data.forEach((item, index) => {
        const x = 60 + index * 70;
        
        ctx.fillStyle = item.color;
        ctx.fillRect(x - 8, legendY - 8, 16, 16);
        
        ctx.fillStyle = '#94a3b8';
        ctx.font = '12px sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(item.label, x, legendY + 20);
    });
});