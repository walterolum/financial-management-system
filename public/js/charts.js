/**
 * LOMAM-MOT Agro Inputs - Charts Module
 * Lightweight canvas-based charting (no external dependencies)
 */

App.charts = {
    _instances: {},
    _colors: {
        primary: '#22c55e',
        primaryLight: '#86efac',
        primaryDark: '#15803d',
        accent: '#3b82f6',
        warning: '#f59e0b',
        danger: '#ef4444',
        purple: '#8b5cf6',
        pink: '#ec4899',
        teal: '#14b8a6',
        palette: ['#22c55e', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#14b8a6', '#f97316']
    },

    /**
     * Get or create a canvas context
     * @private
     * @param {string} canvasId
     * @returns {{canvas: HTMLCanvasElement, ctx: CanvasRenderingContext2D}}
     */
    _getContext(canvasId) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return null;

        // Make responsive
        const container = canvas.parentElement;
        if (container) {
            canvas.width = container.clientWidth || 600;
            const height = canvas.getAttribute('height') || container.clientHeight || 350;
            canvas.height = parseInt(height, 10);
        }

        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        return { canvas, ctx };
    },

    /**
     * Handle mouse events for tooltips
     * @private
     * @param {HTMLCanvasElement} canvas
     * @param {Array} hitAreas - [{x, y, w, h, label, value, onHover}]
     * @param {string} tooltipId
     */
    _initTooltip(canvas, hitAreas, tooltipId) {
        let tooltip = document.getElementById(tooltipId);
        if (!tooltip) {
            tooltip = document.createElement('div');
            tooltip.id = tooltipId;
            tooltip.style.cssText = `
                position:fixed;pointer-events:none;background:#1f2937;color:#fff;
                padding:8px 12px;border-radius:6px;font-size:12px;z-index:9999;
                display:none;box-shadow:0 4px 12px rgba(0,0,0,0.2);white-space:nowrap;
                transition:opacity 0.15s;
            `;
            document.body.appendChild(tooltip);
        }

        canvas.addEventListener('mousemove', (e) => {
            const rect = canvas.getBoundingClientRect();
            const mx = e.clientX - rect.left;
            const my = e.clientY - rect.top;

            let found = false;
            for (const area of hitAreas) {
                if (mx >= area.x && mx <= area.x + area.w && my >= area.y && my <= area.y + area.h) {
                    tooltip.style.display = 'block';
                    tooltip.style.left = (e.clientX + 12) + 'px';
                    tooltip.style.top = (e.clientY - 8) + 'px';
                    tooltip.textContent = `${area.label}: ${area.value}`;
                    found = true;
                    canvas.style.cursor = 'pointer';
                    if (area.onHover) area.onHover(area);
                    break;
                }
            }
            if (!found) {
                tooltip.style.display = 'none';
                canvas.style.cursor = 'default';
            }
        });

        canvas.addEventListener('mouseleave', () => {
            tooltip.style.display = 'none';
            canvas.style.cursor = 'default';
        });
    },

    /**
     * Draw the chart background and grid
     * @private
     * @param {CanvasRenderingContext2D} ctx
     * @param {number} w
     * @param {number} h
     * @param {number} paddingTop
     * @param {number} paddingBottom
     * @param {number} paddingLeft
     * @param {number} paddingRight
     * @param {number} gridLines
     */
    _drawGrid(ctx, w, h, paddingTop, paddingBottom, paddingLeft, paddingRight, gridLines = 5) {
        const chartArea = {
            left: paddingLeft,
            right: w - paddingRight,
            top: paddingTop,
            bottom: h - paddingBottom,
            width: w - paddingLeft - paddingRight,
            height: h - paddingTop - paddingBottom
        };

        // Background
        ctx.fillStyle = '#fafafa';
        ctx.fillRect(0, 0, w, h);

        // Grid lines
        ctx.strokeStyle = '#e5e7eb';
        ctx.lineWidth = 1;
        ctx.setLineDash([4, 4]);

        for (let i = 0; i <= gridLines; i++) {
            const y = chartArea.top + (chartArea.height / gridLines) * i;
            ctx.beginPath();
            ctx.moveTo(chartArea.left, y);
            ctx.lineTo(chartArea.right, y);
            ctx.stroke();
        }

        ctx.setLineDash([]);
        return chartArea;
    },

    /**
     * Format large numbers
     * @private
     * @param {number} num
     * @returns {string}
     */
    _formatNum(num) {
        if (Math.abs(num) >= 1000000) return (num / 1000000).toFixed(1) + 'M';
        if (Math.abs(num) >= 1000) return (num / 1000).toFixed(1) + 'K';
        return num.toLocaleString();
    },

    /* ===========================
       BAR CHART
       =========================== */

    /**
     * Draw a vertical bar chart
     * @param {string} canvasId - Canvas element ID
     * @param {Object} data - { labels: [], datasets: [{ label, data: [], color }] }
     * @param {Object} options - { title, showLegend, showGrid, animate }
     */
    barChart(canvasId, data, options = {}) {
        const ctx2 = this._getContext(canvasId);
        if (!ctx2) return;

        const { canvas, ctx } = ctx2;
        const w = canvas.width;
        const h = canvas.height;
        const paddingTop = options.title ? 50 : 30;
        const paddingBottom = 60;
        const paddingLeft = 70;
        const paddingRight = 20;
        const gridLines = 5;

        const chartArea = this._drawGrid(ctx, w, h, paddingTop, paddingBottom, paddingLeft, paddingRight, gridLines);

        if (!data || !data.labels || data.labels.length === 0) {
            ctx.fillStyle = '#9ca3af';
            ctx.font = '14px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('No data available', w / 2, h / 2);
            return;
        }

        const labels = data.labels;
        const datasets = data.datasets || [{ data: data.data || [], color: this._colors.primary, label: data.label || '' }];
        const numDatasets = datasets.length;

        // Find max value
        let maxVal = 0;
        datasets.forEach(ds => {
            ds.data.forEach(v => { if (v > maxVal) maxVal = v; });
        });
        maxVal = maxVal * 1.1 || 10;

        // Title
        if (options.title) {
            ctx.fillStyle = '#1f2937';
            ctx.font = 'bold 15px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(options.title, w / 2, 24);
        }

        // Y-axis labels
        ctx.fillStyle = '#6b7280';
        ctx.font = '11px sans-serif';
        ctx.textAlign = 'right';
        for (let i = 0; i <= gridLines; i++) {
            const val = maxVal - (maxVal / gridLines) * i;
            const y = chartArea.top + (chartArea.height / gridLines) * i;
            ctx.fillText(this._formatNum(Math.round(val)), chartArea.left - 8, y + 4);
        }

        // Bars
        const hitAreas = [];
        const totalBars = labels.length;
        const groupWidth = chartArea.width / totalBars;
        const barWidth = (groupWidth * 0.7) / numDatasets;
        const gap = groupWidth * 0.3;

        labels.forEach((label, i) => {
            datasets.forEach((ds, di) => {
                const val = ds.data[i] || 0;
                const barH = (val / maxVal) * chartArea.height;
                const x = chartArea.left + groupWidth * i + gap / 2 + barWidth * di;
                const y = chartArea.bottom - barH;
                const color = ds.color || this._colors.palette[di % this._colors.palette.length];

                // Store for animation
                hitAreas.push({
                    x, y, w: barWidth, h: barH,
                    label: `${ds.label || label}`,
                    value: this._formatNum(val),
                    origY: y, origH: barH
                });

                // Draw bar with gradient
                const grad = ctx.createLinearGradient(x, y, x, chartArea.bottom);
                grad.addColorStop(0, color);
                grad.addColorStop(1, this._adjustAlpha(color, 0.7));
                ctx.fillStyle = grad;

                if (options.animate !== false) {
                    this._animateBar(ctx, x, chartArea.bottom, barWidth, 0, barH, grad);
                } else {
                    this._roundRect(ctx, x, y, barWidth, barH, 3);
                    ctx.fill();
                }

                // Value on top
                ctx.fillStyle = '#374151';
                ctx.font = '10px sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(this._formatNum(val), x + barWidth / 2, y - 6);
            });

            // X-axis labels
            ctx.fillStyle = '#6b7280';
            ctx.font = '11px sans-serif';
            ctx.textAlign = 'center';
            const xPos = chartArea.left + groupWidth * i + groupWidth / 2;
            ctx.fillText(label.length > 10 ? label.substring(0, 10) + '...' : label, xPos, chartArea.bottom + 18);
        });

        // Legend
        if (options.showLegend !== false && numDatasets > 1) {
            this._drawLegend(ctx, datasets.map((ds, i) => ({
                label: ds.label,
                color: ds.color || this._colors.palette[i % this._colors.palette.length]
            })), w, paddingBottom);
        }

        // Tooltip
        this._initTooltip(canvas, hitAreas, `tooltip-${canvasId}`);
    },

    /**
     * Animate a bar growing
     * @private
     */
    _animateBar(ctx, x, bottom, width, startH, targetH, fillStyle) {
        let frame = 0;
        const totalFrames = 30;
        const draw = () => {
            frame++;
            const progress = Math.min(frame / totalFrames, 1);
            const eased = 1 - Math.pow(1 - progress, 3); // ease out cubic
            const h = targetH * eased;
            const y = bottom - h;
            ctx.clearRect(x - 1, 0, width + 2, bottom + 1);
            ctx.fillStyle = fillStyle;
            ctx.globalAlpha = 0.3;
            ctx.fillRect(0, 0, ctx.canvas.width, bottom + 1);
            ctx.globalAlpha = 1;
            this._roundRect(ctx, x, y, width, h, 3);
            ctx.fill();
            if (frame < totalFrames) requestAnimationFrame(draw);
        };
        draw();
    },

    /* ===========================
       LINE CHART
       =========================== */

    /**
     * Draw a line chart
     * @param {string} canvasId
     * @param {Object} data - { labels: [], datasets: [{ label, data: [], color }] }
     * @param {Object} options - { title, showLegend, showGrid, fill }
     */
    lineChart(canvasId, data, options = {}) {
        const ctx2 = this._getContext(canvasId);
        if (!ctx2) return;

        const { canvas, ctx } = ctx2;
        const w = canvas.width;
        const h = canvas.height;
        const paddingTop = options.title ? 50 : 30;
        const paddingBottom = 60;
        const paddingLeft = 70;
        const paddingRight = 30;

        const chartArea = this._drawGrid(ctx, w, h, paddingTop, paddingBottom, paddingLeft, paddingRight);

        if (!data || !data.labels || data.labels.length === 0) {
            ctx.fillStyle = '#9ca3af';
            ctx.font = '14px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('No data available', w / 2, h / 2);
            return;
        }

        const labels = data.labels;
        const datasets = data.datasets || [{ data: data.data || [], color: this._colors.primary, label: data.label || '' }];

        // Find max
        let maxVal = 0;
        datasets.forEach(ds => ds.data.forEach(v => { if (v > maxVal) maxVal = v; }));
        maxVal = maxVal * 1.15 || 10;

        // Title
        if (options.title) {
            ctx.fillStyle = '#1f2937';
            ctx.font = 'bold 15px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(options.title, w / 2, 24);
        }

        // Y-axis
        ctx.fillStyle = '#6b7280';
        ctx.font = '11px sans-serif';
        ctx.textAlign = 'right';
        for (let i = 0; i <= 5; i++) {
            const val = maxVal - (maxVal / 5) * i;
            const y = chartArea.top + (chartArea.height / 5) * i;
            ctx.fillText(this._formatNum(Math.round(val)), chartArea.left - 8, y + 4);
        }

        // Draw lines
        const hitAreas = [];
        const stepX = chartArea.width / Math.max(labels.length - 1, 1);

        datasets.forEach((ds, di) => {
            const color = ds.color || this._colors.palette[di % this._colors.palette.length];
            const points = ds.data.map((val, i) => ({
                x: chartArea.left + stepX * i,
                y: chartArea.bottom - (val / maxVal) * chartArea.height,
                val
            }));

            // Fill area
            if (options.fill !== false) {
                ctx.beginPath();
                ctx.moveTo(points[0].x, chartArea.bottom);
                points.forEach((p, i) => {
                    if (i === 0) {
                        ctx.lineTo(p.x, p.y);
                    } else {
                        const prev = points[i - 1];
                        const cpx1 = prev.x + (p.x - prev.x) * 0.4;
                        const cpx2 = prev.x + (p.x - prev.x) * 0.6;
                        ctx.bezierCurveTo(cpx1, prev.y, cpx2, p.y, p.x, p.y);
                    }
                });
                ctx.lineTo(points[points.length - 1].x, chartArea.bottom);
                ctx.closePath();
                ctx.fillStyle = this._adjustAlpha(color, 0.15);
                ctx.fill();
            }

            // Line
            ctx.beginPath();
            ctx.strokeStyle = color;
            ctx.lineWidth = 2.5;
            ctx.lineJoin = 'round';
            ctx.lineCap = 'round';

            points.forEach((p, i) => {
                if (i === 0) {
                    ctx.moveTo(p.x, p.y);
                } else {
                    const prev = points[i - 1];
                    const cpx1 = prev.x + (p.x - prev.x) * 0.4;
                    const cpx2 = prev.x + (p.x - prev.x) * 0.6;
                    ctx.bezierCurveTo(cpx1, prev.y, cpx2, p.y, p.x, p.y);
                }
            });
            ctx.stroke();

            // Dots and hit areas
            points.forEach((p, i) => {
                ctx.beginPath();
                ctx.arc(p.x, p.y, 4, 0, Math.PI * 2);
                ctx.fillStyle = '#fff';
                ctx.fill();
                ctx.strokeStyle = color;
                ctx.lineWidth = 2;
                ctx.stroke();

                hitAreas.push({
                    x: p.x - 10, y: p.y - 10, w: 20, h: 20,
                    label: `${ds.label || labels[i]}`,
                    value: this._formatNum(p.val)
                });
            });
        });

        // X-axis labels
        ctx.fillStyle = '#6b7280';
        ctx.font = '11px sans-serif';
        ctx.textAlign = 'center';
        labels.forEach((label, i) => {
            const x = chartArea.left + stepX * i;
            const text = label.length > 8 ? label.substring(0, 8) + '...' : label;
            ctx.fillText(text, x, chartArea.bottom + 18);
        });

        // Legend
        if (options.showLegend !== false && datasets.length > 1) {
            this._drawLegend(ctx, datasets.map((ds, i) => ({
                label: ds.label,
                color: ds.color || this._colors.palette[i]
            })), w, paddingBottom);
        }

        this._initTooltip(canvas, hitAreas, `tooltip-${canvasId}`);
    },

    /* ===========================
       DOUGHNUT / PIE CHART
       =========================== */

    /**
     * Draw a doughnut/pie chart
     * @param {string} canvasId
     * @param {Object} data - { labels: [], data: [], colors: [] }
     * @param {Object} options - { title, showLegend, donut, animate }
     */
    doughnutChart(canvasId, data, options = {}) {
        const ctx2 = this._getContext(canvasId);
        if (!ctx2) return;

        const { canvas, ctx } = ctx2;
        const w = canvas.width;
        const h = canvas.height;
        const centerX = w / 2;
        const centerY = options.title ? (h + 30) / 2 : h / 2;
        const radius = Math.min(w, h) / 2 - 50;
        const innerRadius = options.donut !== false ? radius * 0.55 : 0;

        // Background
        ctx.fillStyle = '#fafafa';
        ctx.fillRect(0, 0, w, h);

        if (!data || !data.data || data.data.length === 0) {
            ctx.fillStyle = '#9ca3af';
            ctx.font = '14px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('No data available', w / 2, h / 2);
            return;
        }

        // Title
        if (options.title) {
            ctx.fillStyle = '#1f2937';
            ctx.font = 'bold 15px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(options.title, w / 2, 24);
        }

        const labels = data.labels;
        const values = data.data;
        const colors = data.colors || this._colors.palette.slice(0, values.length);
        const total = values.reduce((s, v) => s + v, 0);

        let startAngle = -Math.PI / 2;
        const hitAreas = [];

        values.forEach((val, i) => {
            const sliceAngle = (val / total) * Math.PI * 2;
            const endAngle = startAngle + sliceAngle;
            const midAngle = startAngle + sliceAngle / 2;

            // Draw slice
            ctx.beginPath();
            ctx.moveTo(centerX + innerRadius * Math.cos(midAngle), centerY + innerRadius * Math.sin(midAngle));
            ctx.arc(centerX, centerY, radius, startAngle, endAngle);
            ctx.arc(centerX, centerY, innerRadius, endAngle, startAngle, true);
            ctx.closePath();
            ctx.fillStyle = colors[i] || this._colors.palette[i % this._colors.palette.length];
            ctx.fill();

            // Slice border
            ctx.strokeStyle = '#fff';
            ctx.lineWidth = 2;
            ctx.stroke();

            // Label on slice (if large enough)
            const pct = val / total;
            if (pct > 0.05) {
                const labelR = radius - (radius - innerRadius) / 2;
                const lx = centerX + labelR * Math.cos(midAngle);
                const ly = centerY + labelR * Math.sin(midAngle);
                ctx.fillStyle = '#fff';
                ctx.font = 'bold 11px sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(`${(pct * 100).toFixed(1)}%`, lx, ly);
            }

            // Hit area
            hitAreas.push({
                x: centerX - radius, y: centerY - radius,
                w: radius * 2, h: radius * 2,
                label: labels[i] || `Item ${i + 1}`,
                value: `${App.formatMoney(val)} (${(pct * 100).toFixed(1)}%)`,
                startAngle, endAngle
            });

            startAngle = endAngle;
        });

        // Center text
        if (innerRadius > 0) {
            ctx.fillStyle = '#1f2937';
            ctx.font = 'bold 18px sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(this._formatNum(total), centerX, centerY - 8);
            ctx.font = '12px sans-serif';
            ctx.fillStyle = '#6b7280';
            ctx.fillText('Total', centerX, centerY + 14);
        }

        // Legend below chart
        const legendY = centerY + radius + 25;
        const legendCols = Math.min(labels.length, 3);
        const legendWidth = w / legendCols;

        ctx.textAlign = 'left';
        ctx.textBaseline = 'middle';

        labels.forEach((label, i) => {
            const col = i % legendCols;
            const row = Math.floor(i / legendCols);
            const lx = col * legendWidth + 20;
            const ly = legendY + row * 22;

            // Color box
            ctx.fillStyle = colors[i] || this._colors.palette[i];
            ctx.fillRect(lx, ly - 5, 12, 12);

            // Label
            ctx.fillStyle = '#374151';
            ctx.font = '11px sans-serif';
            const text = label.length > 16 ? label.substring(0, 16) + '...' : label;
            ctx.fillText(`${text} (${this._formatNum(val || values[i])})`, lx + 18, ly + 1);
        });

        // Tooltip for doughnut
        let tooltip = document.getElementById(`tooltip-${canvasId}`);
        if (!tooltip) {
            tooltip = document.createElement('div');
            tooltip.id = `tooltip-${canvasId}`;
            tooltip.style.cssText = 'position:fixed;pointer-events:none;background:#1f2937;color:#fff;padding:8px 12px;border-radius:6px;font-size:12px;z-index:9999;display:none;box-shadow:0 4px 12px rgba(0,0,0,0.2);';
            document.body.appendChild(tooltip);
        }

        canvas.addEventListener('mousemove', (e) => {
            const rect = canvas.getBoundingClientRect();
            const mx = e.clientX - rect.left;
            const my = e.clientY - rect.top;
            const dx = mx - centerX;
            const dy = my - centerY;
            const dist = Math.sqrt(dx * dx + dy * dy);
            let angle = Math.atan2(dy, dx);
            if (angle < -Math.PI / 2) angle += Math.PI * 2;

            if (dist >= innerRadius && dist <= radius) {
                for (const area of hitAreas) {
                    let a = angle;
                    if (a < -Math.PI / 2) a += Math.PI * 2;
                    if (a >= area.startAngle && a <= area.endAngle) {
                        tooltip.style.display = 'block';
                        tooltip.style.left = (e.clientX + 12) + 'px';
                        tooltip.style.top = (e.clientY - 8) + 'px';
                        tooltip.textContent = `${area.label}: ${area.value}`;
                        canvas.style.cursor = 'pointer';
                        return;
                    }
                }
            }
            tooltip.style.display = 'none';
            canvas.style.cursor = 'default';
        });

        canvas.addEventListener('mouseleave', () => {
            tooltip.style.display = 'none';
        });
    },

    /* ===========================
       HORIZONTAL BAR CHART
       =========================== */

    /**
     * Draw a horizontal bar chart
     * @param {string} canvasId
     * @param {Object} data - { labels: [], data: [], colors: [] }
     * @param {Object} options - { title, showGrid, barThickness }
     */
    horizontalBarChart(canvasId, data, options = {}) {
        const ctx2 = this._getContext(canvasId);
        if (!ctx2) return;

        const { canvas, ctx } = ctx2;
        const w = canvas.width;
        const h = canvas.height;
        const paddingTop = options.title ? 50 : 20;
        const paddingBottom = 20;
        const paddingLeft = 120;
        const paddingRight = 60;

        ctx.fillStyle = '#fafafa';
        ctx.fillRect(0, 0, w, h);

        if (!data || !data.labels || data.labels.length === 0) {
            ctx.fillStyle = '#9ca3af';
            ctx.font = '14px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('No data available', w / 2, h / 2);
            return;
        }

        if (options.title) {
            ctx.fillStyle = '#1f2937';
            ctx.font = 'bold 15px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(options.title, w / 2, 24);
        }

        const labels = data.labels;
        const values = data.data || [];
        const colors = data.colors || this._colors.palette.slice(0, labels.length);
        const maxVal = Math.max(...values) * 1.1 || 10;

        const chartWidth = w - paddingLeft - paddingRight;
        const chartHeight = h - paddingTop - paddingBottom;
        const barThickness = options.barThickness || Math.min(30, (chartHeight / labels.length) * 0.65);
        const barGap = (chartHeight - barThickness * labels.length) / (labels.length + 1);

        const hitAreas = [];

        // Grid
        if (options.showGrid !== false) {
            ctx.strokeStyle = '#e5e7eb';
            ctx.lineWidth = 1;
            ctx.setLineDash([4, 4]);
            for (let i = 0; i <= 5; i++) {
                const x = paddingLeft + (chartWidth / 5) * i;
                ctx.beginPath();
                ctx.moveTo(x, paddingTop);
                ctx.lineTo(x, h - paddingBottom);
                ctx.stroke();
            }
            ctx.setLineDash([]);
        }

        labels.forEach((label, i) => {
            const val = values[i] || 0;
            const barW = (val / maxVal) * chartWidth;
            const y = paddingTop + barGap + (barThickness + barGap) * i;
            const color = colors[i] || this._colors.palette[i % this._colors.palette.length];

            // Bar
            const grad = ctx.createLinearGradient(paddingLeft, 0, paddingLeft + barW, 0);
            grad.addColorStop(0, this._adjustAlpha(color, 0.8));
            grad.addColorStop(1, color);
            ctx.fillStyle = grad;
            this._roundRect(ctx, paddingLeft, y, barW, barThickness, 3);
            ctx.fill();

            // Label
            ctx.fillStyle = '#374151';
            ctx.font = '12px sans-serif';
            ctx.textAlign = 'right';
            ctx.textBaseline = 'middle';
            const displayLabel = label.length > 15 ? label.substring(0, 15) + '...' : label;
            ctx.fillText(displayLabel, paddingLeft - 10, y + barThickness / 2);

            // Value
            ctx.fillStyle = '#6b7280';
            ctx.font = '11px sans-serif';
            ctx.textAlign = 'left';
            ctx.fillText(this._formatNum(val), paddingLeft + barW + 6, y + barThickness / 2);

            hitAreas.push({
                x: paddingLeft, y, w: barW, h: barThickness,
                label: label, value: this._formatNum(val)
            });
        });

        this._initTooltip(canvas, hitAreas, `tooltip-${canvasId}`);
    },

    /* ===========================
       HELPER METHODS
       =========================== */

    /**
     * Draw a rounded rectangle
     * @private
     */
    _roundRect(ctx, x, y, w, h, r) {
        if (w <= 0 || h <= 0) return;
        r = Math.min(r, w / 2, h / 2);
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.lineTo(x + w - r, y);
        ctx.quadraticCurveTo(x + w, y, x + w, y + r);
        ctx.lineTo(x + w, y + h - r);
        ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
        ctx.lineTo(x + r, y + h);
        ctx.quadraticCurveTo(x, y + h, x, y + h - r);
        ctx.lineTo(x, y + r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.closePath();
    },

    /**
     * Adjust alpha of a hex color
     * @private
     * @param {string} hex
     * @param {number} alpha
     * @returns {string}
     */
    _adjustAlpha(hex, alpha) {
        hex = hex.replace('#', '');
        if (hex.length === 3) hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
        const r = parseInt(hex.substring(0, 2), 16);
        const g = parseInt(hex.substring(2, 4), 16);
        const b = parseInt(hex.substring(4, 6), 16);
        return `rgba(${r},${g},${b},${alpha})`;
    },

    /**
     * Draw a legend
     * @private
     */
    _drawLegend(ctx, items, canvasWidth, paddingBottom) {
        const startX = 10;
        let x = startX;
        const y = ctx.canvas.height - paddingBottom / 2 + 10;

        ctx.font = '11px sans-serif';
        items.forEach((item) => {
            ctx.fillStyle = item.color;
            ctx.fillRect(x, y - 5, 10, 10);
            x += 14;
            ctx.fillStyle = '#374151';
            ctx.textAlign = 'left';
            ctx.textBaseline = 'middle';
            const label = (item.label || '').length > 20 ? item.label.substring(0, 20) + '...' : (item.label || '');
            ctx.fillText(label, x, y);
            x += ctx.measureText(label).width + 24;
        });
    }
};
