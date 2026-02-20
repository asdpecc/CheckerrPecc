<html lang="pt-BR"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeccRefs | Checker ZeroAuth</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;family=Montserrat:wght@700;800;900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary: #4b5563;
            --primary-dark: #1f2937;
            --primary-light: #9ca3af;
            --primary-lighter: #d1d5db;
            --primary-bg: #0f1115;
            --secondary-bg: #13161a;
            --card-bg: rgba(31, 34, 39, 0.7);
            --card-bg-hover: rgba(37, 40, 46, 0.8);
            --text-primary: #e5e7eb;
            --text-secondary: #9ca3af;
            --text-muted: #6b7280;
            --border: rgba(75, 85, 99, 0.3);
            --border-hover: rgba(156, 163, 175, 0.4);
            --success: #48bb78;
            --success-dark: #2f855a;
            --success-light: rgba(72, 187, 120, 0.2);
            --warning: #ecc94b;
            --warning-dark: #d69e2e;
            --warning-light: rgba(236, 201, 75, 0.2);
            --error: #f56565;
            --error-dark: #c53030;
            --error-light: rgba(245, 101, 101, 0.2);
            --info: #4299e1;
            --info-dark: #3182ce;
            --info-light: rgba(66, 153, 225, 0.2);
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
            --shadow-primary: 0 0 15px rgba(107, 114, 128, 0.25);
            --shadow-success: 0 0 15px rgba(72, 187, 120, 0.3);
            --shadow-warning: 0 0 15px rgba(236, 201, 75, 0.3);
            --shadow-error: 0 0 15px rgba(245, 101, 101, 0.3);
            --shadow-info: 0 0 15px rgba(66, 153, 225, 0.3);
            --transition-fast: 0.15s ease;
            --transition-normal: 0.25s ease;
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-full: 9999px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--primary-bg);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        #particles-js {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .app-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            max-width: 1400px;
            margin: 0 auto;
            padding: 1.5rem;
            position: relative;
            z-index: 1;
        }

        /* Header Styles */
        .app-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border);
            position: relative;
        }

        .app-header::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(to right, 
                transparent, 
                var(--primary-light), 
                transparent);
            filter: blur(1px);
        }

        .app-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .app-logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-md), var(--shadow-primary);
        }

        .app-logo-icon i {
            font-size: 1.5rem;
            color: white;
        }

        .app-title h1 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.75rem;
            background: linear-gradient(to right, var(--text-primary), var(--primary-light));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 0.125rem;
        }

        .app-title p {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        .app-actions {
            display: flex;
            gap: 0.75rem;
        }

        /* Main Content */
        .app-content {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            flex: 1;
        }

        .counters {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .counter {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: 1.25rem;
            text-align: center;
            box-shadow: var(--shadow-md);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            transition: all var(--transition-normal);
        }

        .counter:hover {
            transform: translateY(-3px);
            border-color: var(--border-hover);
            box-shadow: var(--shadow-lg);
            background: var(--card-bg-hover);
        }

        .counter.approved {
            border-top: 3px solid var(--success);
        }

        .counter.rejected {
            border-top: 3px solid var(--error);
        }

        .counter.errors {
            border-top: 3px solid var(--warning);
        }

        .counter-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.75rem;
            transition: transform var(--transition-normal);
        }

        .counter:hover .counter-icon {
            transform: scale(1.05);
        }

        .counter.approved .counter-icon {
            background: var(--success-light);
            color: var(--success);
            box-shadow: 0 0 10px var(--success-light);
        }

        .counter.rejected .counter-icon {
            background: var(--error-light);
            color: var(--error);
            box-shadow: 0 0 10px var(--error-light);
        }

        .counter.errors .counter-icon {
            background: var(--warning-light);
            color: var(--warning);
            box-shadow: 0 0 10px var(--warning-light);
        }

        .counter-icon i {
            font-size: 1.5rem;
        }

        .counter-label {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .counter-value {
            font-size: 2rem;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
        }

        .counter.approved .counter-value {
            color: var(--success);
        }

        .counter.rejected .counter-value {
            color: var(--error);
        }

        .counter.errors .counter-value {
            color: var(--warning);
        }

        /* Progress Bar */
        .progress-container {
            width: 100%;
            height: 8px;
            background-color: rgba(26, 22, 37, 0.5);
            border-radius: var(--radius-full);
            overflow: hidden;
            margin-bottom: 1rem;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            width: 0%;
            transition: width 0.5s ease;
            border-radius: var(--radius-full);
            position: relative;
            overflow: hidden;
        }

        .progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(
                to right,
                rgba(255, 255, 255, 0),
                rgba(255, 255, 255, 0.2),
                rgba(255, 255, 255, 0)
            );
            transform: translateX(-100%);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            100% { transform: translateX(100%); }
        }

        /* Control Panel */
        .control-panel {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            transition: all var(--transition-normal);
        }

        .card:hover {
            border-color: var(--border-hover);
            box-shadow: var(--shadow-lg);
            background: var(--card-bg-hover);
        }

        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.25rem;
            gap: 0.75rem;
        }

        .card-icon {
            width: 36px;
            height: 36px;
            background: rgba(75, 85, 99, 0.15);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 8px var(--shadow-primary);
            transition: transform var(--transition-normal);
        }

        .card:hover .card-icon {
            transform: scale(1.05);
        }

        .card-icon i {
            font-size: 1.125rem;
            color: var(--primary-light);
        }

        .card-title {
            font-weight: 600;
            font-size: 1.125rem;
            color: var(--text-primary);
        }

        .card-body {
            margin-bottom: 1.25rem;
        }

        .card-footer {
            margin-top: 1.25rem;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        textarea, input, select {
            width: 100%;
            background-color: rgba(26, 22, 37, 0.6);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            color: var(--text-primary);
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all var(--transition-normal);
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        textarea {
            height: 120px;
            resize: vertical;
            line-height: 1.5;
        }

        textarea:focus, input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(75, 85, 99, 0.2), inset 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            border-radius: var(--radius-md);
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all var(--transition-normal);
            border: none;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .btn:active {
            transform: translateY(1px);
        }

        .btn i {
            font-size: 0.95rem;
            transition: transform var(--transition-fast);
        }

        .btn:hover i {
            transform: scale(1.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 3px 10px rgba(75, 85, 99, 0.25);
        }

        .btn-primary:hover {
            box-shadow: 0 4px 12px rgba(75, 85, 99, 0.35);
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
        }

        .btn-secondary {
            background-color: rgba(160, 174, 192, 0.1);
            color: var(--text-secondary);
            border: 1px solid rgba(160, 174, 192, 0.2);
        }

        .btn-secondary:hover {
            background-color: rgba(160, 174, 192, 0.2);
            color: var(--text-primary);
            border-color: rgba(160, 174, 192, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), var(--success-dark));
            color: white;
            box-shadow: 0 3px 10px rgba(72, 187, 120, 0.25);
        }

        .btn-success:hover {
            box-shadow: 0 4px 12px rgba(72, 187, 120, 0.35);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--error), var(--error-dark));
            color: white;
            box-shadow: 0 3px 10px rgba(245, 101, 101, 0.25);
        }

        .btn-danger:hover {
            box-shadow: 0 4px 12px rgba(245, 101, 101, 0.35);
        }

        .btn-sm {
            padding: 0.4rem 0.875rem;
            font-size: 0.8125rem;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn:disabled:hover {
            transform: none;
        }

        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 1px solid var(--border);
            margin-bottom: 1.25rem;
            position: relative;
        }

        .tabs::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(to right, 
                transparent, 
                var(--primary-light), 
                transparent);
            filter: blur(1px);
        }

        .tab {
            padding: 0.75rem 1.5rem;
            cursor: pointer;
            font-weight: 500;
            color: var(--text-secondary);
            position: relative;
            transition: all var(--transition-normal);
        }

        .tab::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            transform: scaleX(0);
            transition: transform var(--transition-normal);
            border-radius: 2px 2px 0 0;
            z-index: 1;
        }

        .tab:hover {
            color: var(--text-primary);
        }

        .tab.active {
            color: var(--primary-light);
        }

        .tab.active::after {
            transform: scaleX(1);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .table-container {
            overflow-x: auto;
            border-radius: var(--radius-lg);
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-md);
            transition: all var(--transition-normal);
        }

        .table-container:hover {
            border-color: var(--border-hover);
            box-shadow: var(--shadow-lg);
            background: var(--card-bg-hover);
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
        }

        .results-table th {
            text-align: left;
            padding: 1rem 1.25rem;
            background-color: rgba(26, 22, 37, 0.4);
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.875rem;
            border-bottom: 1px solid var(--border);
        }

        .results-table th:first-child {
            border-top-left-radius: var(--radius-lg);
        }

        .results-table th:last-child {
            border-top-right-radius: var(--radius-lg);
        }

        .results-table td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            color: var(--text-primary);
            font-size: 0.875rem;
            transition: background-color var(--transition-fast);
        }

        .results-table tr:last-child td {
            border-bottom: none;
        }

        .results-table tr:last-child td:first-child {
            border-bottom-left-radius: var(--radius-lg);
        }

        .results-table tr:last-child td:last-child {
            border-bottom-right-radius: var(--radius-lg);
        }

        .results-table tr:hover td {
            background-color: rgba(75, 85, 99, 0.08);
        }

        .action-icons {
            display: flex;
            gap: 0.75rem;
        }

        .action-icon {
            cursor: pointer;
            transition: all var(--transition-normal);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action-icon i {
            transition: transform var(--transition-fast);
        }

        .action-icon:hover i {
            transform: scale(1.1);
        }

        .copy-icon {
            background-color: var(--info-light);
            color: var(--info);
        }

        .copy-icon:hover {
            background-color: rgba(66, 153, 225, 0.3);
        }

        .delete-icon {
            background-color: var(--error-light);
            color: var(--error);
        }

        .delete-icon:hover {
            background-color: rgba(245, 101, 101, 0.3);
        }

        .empty-message {
            text-align: center;
            padding: 3rem 1.5rem;
            color: var(--text-muted);
            font-style: italic;
        }

        /* Horizontal Rule */
        hr {
            border: none;
            height: 1px;
            background: var(--border);
            margin: 1.5rem 0;
            position: relative;
        }

        hr.gradient {
            height: 1px;
            background: linear-gradient(to right, 
                transparent, 
                var(--primary-light), 
                transparent);
            margin: 2rem 0;
            position: relative;
        }

        hr.gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: inherit;
            filter: blur(1px);
        }

        /* Footer */
        .app-footer {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 0.875rem;
            position: relative;
        }

        .app-footer::before {
            content: '';
            position: absolute;
            top: -1px;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(to right, 
                transparent, 
                var(--primary-light), 
                transparent);
            filter: blur(1px);
        }

        .app-footer a {
            color: var(--primary-light);
            text-decoration: none;
            transition: all var(--transition-fast);
            position: relative;
        }

        .app-footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 1px;
            background-color: var(--primary-light);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform var(--transition-normal);
        }

        .app-footer a:hover {
            color: var(--primary-lighter);
        }

        .app-footer a:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .heart-icon {
            color: var(--primary-light);
            display: inline-block;
            animation: heartbeat 1.5s infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Toast Notifications */
        #toast-container {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            z-index: 9999;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .app-container {
                padding: 1rem;
            }

            .app-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .app-actions {
                width: 100%;
                justify-content: space-between;
            }

            .counters {
                grid-template-columns: 1fr;
            }

            .btn {
                padding: 0.5rem 1rem;
            }

            .results-table th, 
            .results-table td {
                padding: 0.875rem 1rem;
            }

            .gateway-form {
                flex-direction: column;
            }
        }

        /* Dark mode toggle */
        .theme-switch {
            position: relative;
            width: 60px;
            height: 30px;
            background-color: var(--primary-dark);
            border-radius: 15px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: flex;
            align-items: center;
            padding: 0 5px;
        }

        .theme-switch-toggle {
            position: absolute;
            left: 4px;
            width: 22px;
            height: 22px;
            background-color: #fff;
            border-radius: 50%;
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-dark);
            font-size: 12px;
        }

        .theme-switch.dark .theme-switch-toggle {
            transform: translateX(30px);
        }

        .theme-switch .sun-icon,
        .theme-switch .moon-icon {
            position: absolute;
            color: #fff;
            font-size: 14px;
        }

        .theme-switch .sun-icon {
            right: 7px;
        }

        .theme-switch .moon-icon {
            left: 7px;
        }
    </style>
<style>.swal2-popup.swal2-toast{box-sizing:border-box;grid-column:1/4 !important;grid-row:1/4 !important;grid-template-columns:min-content auto min-content;padding:1em;overflow-y:hidden;background:#fff;box-shadow:0 0 1px rgba(0,0,0,.075),0 1px 2px rgba(0,0,0,.075),1px 2px 4px rgba(0,0,0,.075),1px 3px 8px rgba(0,0,0,.075),2px 4px 16px rgba(0,0,0,.075);pointer-events:all}.swal2-popup.swal2-toast>*{grid-column:2}.swal2-popup.swal2-toast .swal2-title{margin:.5em 1em;padding:0;font-size:1em;text-align:initial}.swal2-popup.swal2-toast .swal2-loading{justify-content:center}.swal2-popup.swal2-toast .swal2-input{height:2em;margin:.5em;font-size:1em}.swal2-popup.swal2-toast .swal2-validation-message{font-size:1em}.swal2-popup.swal2-toast .swal2-footer{margin:.5em 0 0;padding:.5em 0 0;font-size:.8em}.swal2-popup.swal2-toast .swal2-close{grid-column:3/3;grid-row:1/99;align-self:center;width:.8em;height:.8em;margin:0;font-size:2em}.swal2-popup.swal2-toast .swal2-html-container{margin:.5em 1em;padding:0;overflow:initial;font-size:1em;text-align:initial}.swal2-popup.swal2-toast .swal2-html-container:empty{padding:0}.swal2-popup.swal2-toast .swal2-loader{grid-column:1;grid-row:1/99;align-self:center;width:2em;height:2em;margin:.25em}.swal2-popup.swal2-toast .swal2-icon{grid-column:1;grid-row:1/99;align-self:center;width:2em;min-width:2em;height:2em;margin:0 .5em 0 0}.swal2-popup.swal2-toast .swal2-icon .swal2-icon-content{display:flex;align-items:center;font-size:1.8em;font-weight:bold}.swal2-popup.swal2-toast .swal2-icon.swal2-success .swal2-success-ring{width:2em;height:2em}.swal2-popup.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line]{top:.875em;width:1.375em}.swal2-popup.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=left]{left:.3125em}.swal2-popup.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=right]{right:.3125em}.swal2-popup.swal2-toast .swal2-actions{justify-content:flex-start;height:auto;margin:0;margin-top:.5em;padding:0 .5em}.swal2-popup.swal2-toast .swal2-styled{margin:.25em .5em;padding:.4em .6em;font-size:1em}.swal2-popup.swal2-toast .swal2-success{border-color:#a5dc86}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-circular-line]{position:absolute;width:1.6em;height:3em;transform:rotate(45deg);border-radius:50%}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-circular-line][class$=left]{top:-0.8em;left:-0.5em;transform:rotate(-45deg);transform-origin:2em 2em;border-radius:4em 0 0 4em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-circular-line][class$=right]{top:-0.25em;left:.9375em;transform-origin:0 1.5em;border-radius:0 4em 4em 0}.swal2-popup.swal2-toast .swal2-success .swal2-success-ring{width:2em;height:2em}.swal2-popup.swal2-toast .swal2-success .swal2-success-fix{top:0;left:.4375em;width:.4375em;height:2.6875em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-line]{height:.3125em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-line][class$=tip]{top:1.125em;left:.1875em;width:.75em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-line][class$=long]{top:.9375em;right:.1875em;width:1.375em}.swal2-popup.swal2-toast .swal2-success.swal2-icon-show .swal2-success-line-tip{animation:swal2-toast-animate-success-line-tip .75s}.swal2-popup.swal2-toast .swal2-success.swal2-icon-show .swal2-success-line-long{animation:swal2-toast-animate-success-line-long .75s}.swal2-popup.swal2-toast.swal2-show{animation:swal2-toast-show .5s}.swal2-popup.swal2-toast.swal2-hide{animation:swal2-toast-hide .1s forwards}div:where(.swal2-container){display:grid;position:fixed;z-index:1060;inset:0;box-sizing:border-box;grid-template-areas:"top-start     top            top-end" "center-start  center         center-end" "bottom-start  bottom-center  bottom-end";grid-template-rows:minmax(min-content, auto) minmax(min-content, auto) minmax(min-content, auto);height:100%;padding:.625em;overflow-x:hidden;transition:background-color .1s;-webkit-overflow-scrolling:touch}div:where(.swal2-container).swal2-backdrop-show,div:where(.swal2-container).swal2-noanimation{background:rgba(0,0,0,.4)}div:where(.swal2-container).swal2-backdrop-hide{background:rgba(0,0,0,0) !important}div:where(.swal2-container).swal2-top-start,div:where(.swal2-container).swal2-center-start,div:where(.swal2-container).swal2-bottom-start{grid-template-columns:minmax(0, 1fr) auto auto}div:where(.swal2-container).swal2-top,div:where(.swal2-container).swal2-center,div:where(.swal2-container).swal2-bottom{grid-template-columns:auto minmax(0, 1fr) auto}div:where(.swal2-container).swal2-top-end,div:where(.swal2-container).swal2-center-end,div:where(.swal2-container).swal2-bottom-end{grid-template-columns:auto auto minmax(0, 1fr)}div:where(.swal2-container).swal2-top-start>.swal2-popup{align-self:start}div:where(.swal2-container).swal2-top>.swal2-popup{grid-column:2;align-self:start;justify-self:center}div:where(.swal2-container).swal2-top-end>.swal2-popup,div:where(.swal2-container).swal2-top-right>.swal2-popup{grid-column:3;align-self:start;justify-self:end}div:where(.swal2-container).swal2-center-start>.swal2-popup,div:where(.swal2-container).swal2-center-left>.swal2-popup{grid-row:2;align-self:center}div:where(.swal2-container).swal2-center>.swal2-popup{grid-column:2;grid-row:2;align-self:center;justify-self:center}div:where(.swal2-container).swal2-center-end>.swal2-popup,div:where(.swal2-container).swal2-center-right>.swal2-popup{grid-column:3;grid-row:2;align-self:center;justify-self:end}div:where(.swal2-container).swal2-bottom-start>.swal2-popup,div:where(.swal2-container).swal2-bottom-left>.swal2-popup{grid-column:1;grid-row:3;align-self:end}div:where(.swal2-container).swal2-bottom>.swal2-popup{grid-column:2;grid-row:3;justify-self:center;align-self:end}div:where(.swal2-container).swal2-bottom-end>.swal2-popup,div:where(.swal2-container).swal2-bottom-right>.swal2-popup{grid-column:3;grid-row:3;align-self:end;justify-self:end}div:where(.swal2-container).swal2-grow-row>.swal2-popup,div:where(.swal2-container).swal2-grow-fullscreen>.swal2-popup{grid-column:1/4;width:100%}div:where(.swal2-container).swal2-grow-column>.swal2-popup,div:where(.swal2-container).swal2-grow-fullscreen>.swal2-popup{grid-row:1/4;align-self:stretch}div:where(.swal2-container).swal2-no-transition{transition:none !important}div:where(.swal2-container) div:where(.swal2-popup){display:none;position:relative;box-sizing:border-box;grid-template-columns:minmax(0, 100%);width:32em;max-width:100%;padding:0 0 1.25em;border:none;border-radius:5px;background:#fff;color:#545454;font-family:inherit;font-size:1rem}div:where(.swal2-container) div:where(.swal2-popup):focus{outline:none}div:where(.swal2-container) div:where(.swal2-popup).swal2-loading{overflow-y:hidden}div:where(.swal2-container) h2:where(.swal2-title){position:relative;max-width:100%;margin:0;padding:.8em 1em 0;color:inherit;font-size:1.875em;font-weight:600;text-align:center;text-transform:none;word-wrap:break-word}div:where(.swal2-container) div:where(.swal2-actions){display:flex;z-index:1;box-sizing:border-box;flex-wrap:wrap;align-items:center;justify-content:center;width:auto;margin:1.25em auto 0;padding:0}div:where(.swal2-container) div:where(.swal2-actions):not(.swal2-loading) .swal2-styled[disabled]{opacity:.4}div:where(.swal2-container) div:where(.swal2-actions):not(.swal2-loading) .swal2-styled:hover{background-image:linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1))}div:where(.swal2-container) div:where(.swal2-actions):not(.swal2-loading) .swal2-styled:active{background-image:linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2))}div:where(.swal2-container) div:where(.swal2-loader){display:none;align-items:center;justify-content:center;width:2.2em;height:2.2em;margin:0 1.875em;animation:swal2-rotate-loading 1.5s linear 0s infinite normal;border-width:.25em;border-style:solid;border-radius:100%;border-color:#2778c4 rgba(0,0,0,0) #2778c4 rgba(0,0,0,0)}div:where(.swal2-container) button:where(.swal2-styled){margin:.3125em;padding:.625em 1.1em;transition:box-shadow .1s;box-shadow:0 0 0 3px rgba(0,0,0,0);font-weight:500}div:where(.swal2-container) button:where(.swal2-styled):not([disabled]){cursor:pointer}div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm{border:0;border-radius:.25em;background:initial;background-color:#7066e0;color:#fff;font-size:1em}div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm:focus{box-shadow:0 0 0 3px rgba(112,102,224,.5)}div:where(.swal2-container) button:where(.swal2-styled).swal2-deny{border:0;border-radius:.25em;background:initial;background-color:#dc3741;color:#fff;font-size:1em}div:where(.swal2-container) button:where(.swal2-styled).swal2-deny:focus{box-shadow:0 0 0 3px rgba(220,55,65,.5)}div:where(.swal2-container) button:where(.swal2-styled).swal2-cancel{border:0;border-radius:.25em;background:initial;background-color:#6e7881;color:#fff;font-size:1em}div:where(.swal2-container) button:where(.swal2-styled).swal2-cancel:focus{box-shadow:0 0 0 3px rgba(110,120,129,.5)}div:where(.swal2-container) button:where(.swal2-styled).swal2-default-outline:focus{box-shadow:0 0 0 3px rgba(100,150,200,.5)}div:where(.swal2-container) button:where(.swal2-styled):focus{outline:none}div:where(.swal2-container) button:where(.swal2-styled)::-moz-focus-inner{border:0}div:where(.swal2-container) div:where(.swal2-footer){margin:1em 0 0;padding:1em 1em 0;border-top:1px solid #eee;color:inherit;font-size:1em;text-align:center}div:where(.swal2-container) .swal2-timer-progress-bar-container{position:absolute;right:0;bottom:0;left:0;grid-column:auto !important;overflow:hidden;border-bottom-right-radius:5px;border-bottom-left-radius:5px}div:where(.swal2-container) div:where(.swal2-timer-progress-bar){width:100%;height:.25em;background:rgba(0,0,0,.2)}div:where(.swal2-container) img:where(.swal2-image){max-width:100%;margin:2em auto 1em}div:where(.swal2-container) button:where(.swal2-close){z-index:2;align-items:center;justify-content:center;width:1.2em;height:1.2em;margin-top:0;margin-right:0;margin-bottom:-1.2em;padding:0;overflow:hidden;transition:color .1s,box-shadow .1s;border:none;border-radius:5px;background:rgba(0,0,0,0);color:#ccc;font-family:monospace;font-size:2.5em;cursor:pointer;justify-self:end}div:where(.swal2-container) button:where(.swal2-close):hover{transform:none;background:rgba(0,0,0,0);color:#f27474}div:where(.swal2-container) button:where(.swal2-close):focus{outline:none;box-shadow:inset 0 0 0 3px rgba(100,150,200,.5)}div:where(.swal2-container) button:where(.swal2-close)::-moz-focus-inner{border:0}div:where(.swal2-container) .swal2-html-container{z-index:1;justify-content:center;margin:1em 1.6em .3em;padding:0;overflow:auto;color:inherit;font-size:1.125em;font-weight:normal;line-height:normal;text-align:center;word-wrap:break-word;word-break:break-word}div:where(.swal2-container) input:where(.swal2-input),div:where(.swal2-container) input:where(.swal2-file),div:where(.swal2-container) textarea:where(.swal2-textarea),div:where(.swal2-container) select:where(.swal2-select),div:where(.swal2-container) div:where(.swal2-radio),div:where(.swal2-container) label:where(.swal2-checkbox){margin:1em 2em 3px}div:where(.swal2-container) input:where(.swal2-input),div:where(.swal2-container) input:where(.swal2-file),div:where(.swal2-container) textarea:where(.swal2-textarea){box-sizing:border-box;width:auto;transition:border-color .1s,box-shadow .1s;border:1px solid #d9d9d9;border-radius:.1875em;background:rgba(0,0,0,0);box-shadow:inset 0 1px 1px rgba(0,0,0,.06),0 0 0 3px rgba(0,0,0,0);color:inherit;font-size:1.125em}div:where(.swal2-container) input:where(.swal2-input).swal2-inputerror,div:where(.swal2-container) input:where(.swal2-file).swal2-inputerror,div:where(.swal2-container) textarea:where(.swal2-textarea).swal2-inputerror{border-color:#f27474 !important;box-shadow:0 0 2px #f27474 !important}div:where(.swal2-container) input:where(.swal2-input):focus,div:where(.swal2-container) input:where(.swal2-file):focus,div:where(.swal2-container) textarea:where(.swal2-textarea):focus{border:1px solid #b4dbed;outline:none;box-shadow:inset 0 1px 1px rgba(0,0,0,.06),0 0 0 3px rgba(100,150,200,.5)}div:where(.swal2-container) input:where(.swal2-input)::placeholder,div:where(.swal2-container) input:where(.swal2-file)::placeholder,div:where(.swal2-container) textarea:where(.swal2-textarea)::placeholder{color:#ccc}div:where(.swal2-container) .swal2-range{margin:1em 2em 3px;background:#fff}div:where(.swal2-container) .swal2-range input{width:80%}div:where(.swal2-container) .swal2-range output{width:20%;color:inherit;font-weight:600;text-align:center}div:where(.swal2-container) .swal2-range input,div:where(.swal2-container) .swal2-range output{height:2.625em;padding:0;font-size:1.125em;line-height:2.625em}div:where(.swal2-container) .swal2-input{height:2.625em;padding:0 .75em}div:where(.swal2-container) .swal2-file{width:75%;margin-right:auto;margin-left:auto;background:rgba(0,0,0,0);font-size:1.125em}div:where(.swal2-container) .swal2-textarea{height:6.75em;padding:.75em}div:where(.swal2-container) .swal2-select{min-width:50%;max-width:100%;padding:.375em .625em;background:rgba(0,0,0,0);color:inherit;font-size:1.125em}div:where(.swal2-container) .swal2-radio,div:where(.swal2-container) .swal2-checkbox{align-items:center;justify-content:center;background:#fff;color:inherit}div:where(.swal2-container) .swal2-radio label,div:where(.swal2-container) .swal2-checkbox label{margin:0 .6em;font-size:1.125em}div:where(.swal2-container) .swal2-radio input,div:where(.swal2-container) .swal2-checkbox input{flex-shrink:0;margin:0 .4em}div:where(.swal2-container) label:where(.swal2-input-label){display:flex;justify-content:center;margin:1em auto 0}div:where(.swal2-container) div:where(.swal2-validation-message){align-items:center;justify-content:center;margin:1em 0 0;padding:.625em;overflow:hidden;background:#f0f0f0;color:#666;font-size:1em;font-weight:300}div:where(.swal2-container) div:where(.swal2-validation-message)::before{content:"!";display:inline-block;width:1.5em;min-width:1.5em;height:1.5em;margin:0 .625em;border-radius:50%;background-color:#f27474;color:#fff;font-weight:600;line-height:1.5em;text-align:center}div:where(.swal2-container) .swal2-progress-steps{flex-wrap:wrap;align-items:center;max-width:100%;margin:1.25em auto;padding:0;background:rgba(0,0,0,0);font-weight:600}div:where(.swal2-container) .swal2-progress-steps li{display:inline-block;position:relative}div:where(.swal2-container) .swal2-progress-steps .swal2-progress-step{z-index:20;flex-shrink:0;width:2em;height:2em;border-radius:2em;background:#2778c4;color:#fff;line-height:2em;text-align:center}div:where(.swal2-container) .swal2-progress-steps .swal2-progress-step.swal2-active-progress-step{background:#2778c4}div:where(.swal2-container) .swal2-progress-steps .swal2-progress-step.swal2-active-progress-step~.swal2-progress-step{background:#add8e6;color:#fff}div:where(.swal2-container) .swal2-progress-steps .swal2-progress-step.swal2-active-progress-step~.swal2-progress-step-line{background:#add8e6}div:where(.swal2-container) .swal2-progress-steps .swal2-progress-step-line{z-index:10;flex-shrink:0;width:2.5em;height:.4em;margin:0 -1px;background:#2778c4}div:where(.swal2-icon){position:relative;box-sizing:content-box;justify-content:center;width:5em;height:5em;margin:2.5em auto .6em;border:0.25em solid rgba(0,0,0,0);border-radius:50%;border-color:#000;font-family:inherit;line-height:5em;cursor:default;user-select:none}div:where(.swal2-icon) .swal2-icon-content{display:flex;align-items:center;font-size:3.75em}div:where(.swal2-icon).swal2-error{border-color:#f27474;color:#f27474}div:where(.swal2-icon).swal2-error .swal2-x-mark{position:relative;flex-grow:1}div:where(.swal2-icon).swal2-error [class^=swal2-x-mark-line]{display:block;position:absolute;top:2.3125em;width:2.9375em;height:.3125em;border-radius:.125em;background-color:#f27474}div:where(.swal2-icon).swal2-error [class^=swal2-x-mark-line][class$=left]{left:1.0625em;transform:rotate(45deg)}div:where(.swal2-icon).swal2-error [class^=swal2-x-mark-line][class$=right]{right:1em;transform:rotate(-45deg)}div:where(.swal2-icon).swal2-error.swal2-icon-show{animation:swal2-animate-error-icon .5s}div:where(.swal2-icon).swal2-error.swal2-icon-show .swal2-x-mark{animation:swal2-animate-error-x-mark .5s}div:where(.swal2-icon).swal2-warning{border-color:#facea8;color:#f8bb86}div:where(.swal2-icon).swal2-warning.swal2-icon-show{animation:swal2-animate-error-icon .5s}div:where(.swal2-icon).swal2-warning.swal2-icon-show .swal2-icon-content{animation:swal2-animate-i-mark .5s}div:where(.swal2-icon).swal2-info{border-color:#9de0f6;color:#3fc3ee}div:where(.swal2-icon).swal2-info.swal2-icon-show{animation:swal2-animate-error-icon .5s}div:where(.swal2-icon).swal2-info.swal2-icon-show .swal2-icon-content{animation:swal2-animate-i-mark .8s}div:where(.swal2-icon).swal2-question{border-color:#c9dae1;color:#87adbd}div:where(.swal2-icon).swal2-question.swal2-icon-show{animation:swal2-animate-error-icon .5s}div:where(.swal2-icon).swal2-question.swal2-icon-show .swal2-icon-content{animation:swal2-animate-question-mark .8s}div:where(.swal2-icon).swal2-success{border-color:#a5dc86;color:#a5dc86}div:where(.swal2-icon).swal2-success [class^=swal2-success-circular-line]{position:absolute;width:3.75em;height:7.5em;transform:rotate(45deg);border-radius:50%}div:where(.swal2-icon).swal2-success [class^=swal2-success-circular-line][class$=left]{top:-0.4375em;left:-2.0635em;transform:rotate(-45deg);transform-origin:3.75em 3.75em;border-radius:7.5em 0 0 7.5em}div:where(.swal2-icon).swal2-success [class^=swal2-success-circular-line][class$=right]{top:-0.6875em;left:1.875em;transform:rotate(-45deg);transform-origin:0 3.75em;border-radius:0 7.5em 7.5em 0}div:where(.swal2-icon).swal2-success .swal2-success-ring{position:absolute;z-index:2;top:-0.25em;left:-0.25em;box-sizing:content-box;width:100%;height:100%;border:.25em solid rgba(165,220,134,.3);border-radius:50%}div:where(.swal2-icon).swal2-success .swal2-success-fix{position:absolute;z-index:1;top:.5em;left:1.625em;width:.4375em;height:5.625em;transform:rotate(-45deg)}div:where(.swal2-icon).swal2-success [class^=swal2-success-line]{display:block;position:absolute;z-index:2;height:.3125em;border-radius:.125em;background-color:#a5dc86}div:where(.swal2-icon).swal2-success [class^=swal2-success-line][class$=tip]{top:2.875em;left:.8125em;width:1.5625em;transform:rotate(45deg)}div:where(.swal2-icon).swal2-success [class^=swal2-success-line][class$=long]{top:2.375em;right:.5em;width:2.9375em;transform:rotate(-45deg)}div:where(.swal2-icon).swal2-success.swal2-icon-show .swal2-success-line-tip{animation:swal2-animate-success-line-tip .75s}div:where(.swal2-icon).swal2-success.swal2-icon-show .swal2-success-line-long{animation:swal2-animate-success-line-long .75s}div:where(.swal2-icon).swal2-success.swal2-icon-show .swal2-success-circular-line-right{animation:swal2-rotate-success-circular-line 4.25s ease-in}[class^=swal2]{-webkit-tap-highlight-color:rgba(0,0,0,0)}.swal2-show{animation:swal2-show .3s}.swal2-hide{animation:swal2-hide .15s forwards}.swal2-noanimation{transition:none}.swal2-scrollbar-measure{position:absolute;top:-9999px;width:50px;height:50px;overflow:scroll}.swal2-rtl .swal2-close{margin-right:initial;margin-left:0}.swal2-rtl .swal2-timer-progress-bar{right:0;left:auto}@keyframes swal2-toast-show{0%{transform:translateY(-0.625em) rotateZ(2deg)}33%{transform:translateY(0) rotateZ(-2deg)}66%{transform:translateY(0.3125em) rotateZ(2deg)}100%{transform:translateY(0) rotateZ(0deg)}}@keyframes swal2-toast-hide{100%{transform:rotateZ(1deg);opacity:0}}@keyframes swal2-toast-animate-success-line-tip{0%{top:.5625em;left:.0625em;width:0}54%{top:.125em;left:.125em;width:0}70%{top:.625em;left:-0.25em;width:1.625em}84%{top:1.0625em;left:.75em;width:.5em}100%{top:1.125em;left:.1875em;width:.75em}}@keyframes swal2-toast-animate-success-line-long{0%{top:1.625em;right:1.375em;width:0}65%{top:1.25em;right:.9375em;width:0}84%{top:.9375em;right:0;width:1.125em}100%{top:.9375em;right:.1875em;width:1.375em}}@keyframes swal2-show{0%{transform:scale(0.7)}45%{transform:scale(1.05)}80%{transform:scale(0.95)}100%{transform:scale(1)}}@keyframes swal2-hide{0%{transform:scale(1);opacity:1}100%{transform:scale(0.5);opacity:0}}@keyframes swal2-animate-success-line-tip{0%{top:1.1875em;left:.0625em;width:0}54%{top:1.0625em;left:.125em;width:0}70%{top:2.1875em;left:-0.375em;width:3.125em}84%{top:3em;left:1.3125em;width:1.0625em}100%{top:2.8125em;left:.8125em;width:1.5625em}}@keyframes swal2-animate-success-line-long{0%{top:3.375em;right:2.875em;width:0}65%{top:3.375em;right:2.875em;width:0}84%{top:2.1875em;right:0;width:3.4375em}100%{top:2.375em;right:.5em;width:2.9375em}}@keyframes swal2-rotate-success-circular-line{0%{transform:rotate(-45deg)}5%{transform:rotate(-45deg)}12%{transform:rotate(-405deg)}100%{transform:rotate(-405deg)}}@keyframes swal2-animate-error-x-mark{0%{margin-top:1.625em;transform:scale(0.4);opacity:0}50%{margin-top:1.625em;transform:scale(0.4);opacity:0}80%{margin-top:-0.375em;transform:scale(1.15)}100%{margin-top:0;transform:scale(1);opacity:1}}@keyframes swal2-animate-error-icon{0%{transform:rotateX(100deg);opacity:0}100%{transform:rotateX(0deg);opacity:1}}@keyframes swal2-rotate-loading{0%{transform:rotate(0deg)}100%{transform:rotate(360deg)}}@keyframes swal2-animate-question-mark{0%{transform:rotateY(-360deg)}100%{transform:rotateY(0)}}@keyframes swal2-animate-i-mark{0%{transform:rotateZ(45deg);opacity:0}25%{transform:rotateZ(-25deg);opacity:.4}50%{transform:rotateZ(15deg);opacity:.8}75%{transform:rotateZ(-5deg);opacity:1}100%{transform:rotateX(0);opacity:1}}body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown){overflow:hidden}body.swal2-height-auto{height:auto !important}body.swal2-no-backdrop .swal2-container{background-color:rgba(0,0,0,0) !important;pointer-events:none}body.swal2-no-backdrop .swal2-container .swal2-popup{pointer-events:all}body.swal2-no-backdrop .swal2-container .swal2-modal{box-shadow:0 0 10px rgba(0,0,0,.4)}@media print{body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown){overflow-y:scroll !important}body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown)>[aria-hidden=true]{display:none}body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown) .swal2-container{position:static !important}}body.swal2-toast-shown .swal2-container{box-sizing:border-box;width:360px;max-width:100%;background-color:rgba(0,0,0,0);pointer-events:none}body.swal2-toast-shown .swal2-container.swal2-top{inset:0 auto auto 50%;transform:translateX(-50%)}body.swal2-toast-shown .swal2-container.swal2-top-end,body.swal2-toast-shown .swal2-container.swal2-top-right{inset:0 0 auto auto}body.swal2-toast-shown .swal2-container.swal2-top-start,body.swal2-toast-shown .swal2-container.swal2-top-left{inset:0 auto auto 0}body.swal2-toast-shown .swal2-container.swal2-center-start,body.swal2-toast-shown .swal2-container.swal2-center-left{inset:50% auto auto 0;transform:translateY(-50%)}body.swal2-toast-shown .swal2-container.swal2-center{inset:50% auto auto 50%;transform:translate(-50%, -50%)}body.swal2-toast-shown .swal2-container.swal2-center-end,body.swal2-toast-shown .swal2-container.swal2-center-right{inset:50% 0 auto auto;transform:translateY(-50%)}body.swal2-toast-shown .swal2-container.swal2-bottom-start,body.swal2-toast-shown .swal2-container.swal2-bottom-left{inset:auto auto 0 0}body.swal2-toast-shown .swal2-container.swal2-bottom{inset:auto auto 0 50%;transform:translateX(-50%)}body.swal2-toast-shown .swal2-container.swal2-bottom-end,body.swal2-toast-shown .swal2-container.swal2-bottom-right{inset:auto 0 0 auto}</style></head>
<body>
    <div id="particles-js"><canvas class="particles-js-canvas-el" width="729" height="651" style="width: 100%; height: 100%;"></canvas></div>
    
    <div class="app-container">
        <header class="app-header">
            <div class="app-logo">
                <div class="app-logo-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="app-title">
                    <h1>Checker Zeroauth </h1>
                    <p>Debitando R$00,00</p>
                </div>
            </div>
            <div class="app-actions">
                <div id="themeToggle" class="theme-switch dark">
                    <i class="fas fa-sun sun-icon"></i>
                    <i class="fas fa-moon moon-icon"></i>
                    <div class="theme-switch-toggle">
                        <i class="fas fa-moon"></i>
                    </div>
                </div>
                <button id="helpBtn" class="btn btn-secondary">
                    <i class="fas fa-question-circle"></i>
                    <span>Ajuda</span>
                </button>
            </div>
        </header>

        <main class="app-content">
            <div class="counters">
                <div class="counter approved">
                    <div class="counter-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="counter-label">Aprovados</div>
                    <div id="approvedCount" class="counter-value">0</div>
                </div>
                <div class="counter rejected">
                    <div class="counter-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="counter-label">Reprovados</div>
                    <div id="rejectedCount" class="counter-value">0</div>
                </div>
                <div class="counter errors">
                    <div class="counter-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="counter-label">Erros</div>
                    <div id="errorCount" class="counter-value">0</div>
                </div>
            </div>

            <div class="progress-container">
                <div id="progressBar" class="progress-bar"></div>
            </div>

            <div class="control-panel">
                <div class="card indices-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h3 class="card-title">Lista de Cartões</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="indexList" class="form-label">Cole sua lista abaixo (um por linha)</label>
                            <textarea id="indexList" placeholder="Ex: cc|xx|xxxx|xxx"></textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="indices-actions">
                            <div class="btn-group">
                                <button id="startBtn" class="btn btn-primary">
                                    <i class="fas fa-play"></i>
                                    <span>Iniciar</span>
                                </button>
                                <button id="pauseBtn" class="btn btn-secondary" disabled="">
                                    <i class="fas fa-pause"></i>
                                    <span>Pausar</span>
                                </button>
                                <button id="stopBtn" class="btn btn-secondary" disabled="">
                                    <i class="fas fa-stop"></i>
                                    <span>Parar</span>
                                </button>
                            </div>
                            <br>
                            <button id="clearBtn" class="btn btn-danger">
                                <i class="fas fa-trash-alt"></i>
                                <span>Limpar</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <hr class="gradient">

            <div class="results-section">
                <div class="tabs">
                    <div class="tab active" data-tab="approved">Aprovados</div>
                    <div class="tab" data-tab="rejected">Reprovados</div>
                    <div class="tab" data-tab="errors">Erros</div>
                </div>

                <div id="approvedContent" class="tab-content active">
                    <div class="btn-group" style="margin-bottom: 1rem;">
                        <button id="copyAllApproved" class="btn btn-secondary btn-sm">
                            <i class="fas fa-copy"></i>
                            <span>Copiar Todos</span>
                        </button>
                        <button id="clearApproved" class="btn btn-secondary btn-sm">
                            <i class="fas fa-trash-alt"></i>
                            <span>Limpar Todos</span>
                        </button>
                    </div>
                    <div class="table-container">
                        <table class="results-table">
                            <thead>
                                <tr>
                                    <th>Cartão</th>
                                    <th>Resultado</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody id="approvedTable">
                                <tr>
                                    <td colspan="3" class="empty-message">Nenhum cartão aprovado ainda.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="rejectedContent" class="tab-content">
                    <div class="btn-group" style="margin-bottom: 1rem;">
                        <button id="clearRejected" class="btn btn-secondary btn-sm">
                            <i class="fas fa-trash-alt"></i>
                            <span>Limpar Todos</span>
                        </button>
                    </div>
                    <div class="table-container">
                        <table class="results-table">
                            <thead>
                                <tr>
                                    <th>Cartão</th>
                                    <th>Motivo</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody id="rejectedTable">
                                <tr>
                                    <td colspan="3" class="empty-message">Nenhum cartão reprovado ainda.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="errorsContent" class="tab-content">
                    <div class="btn-group" style="margin-bottom: 1rem;">
                        <button id="clearErrors" class="btn btn-secondary btn-sm">
                            <i class="fas fa-trash-alt"></i>
                            <span>Limpar Todos</span>
                        </button>
                    </div>
                    <div class="table-container">
                        <table class="results-table">
                            <thead>
                                <tr>
                                    <th>Cartão</th>
                                    <th>Erro</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody id="errorsTable">
                                <tr>
                                    <td colspan="3" class="empty-message">Nenhum erro encontrado ainda.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <p><a href="https://t.me/+AKUSKDnCVdIyZTVh" target="_blank">t.me/+AKUSKDnCVdIyZTVh</a></p>
        </footer>
    </div>

    <div id="toast-container"></div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize particles.js with optimized settings for mobile
            particlesJS('particles-js', {
                "particles": {
                    "number": {
                        "value": 40, // Reduced number of particles
                        "density": {
                            "enable": true,
                            "value_area": 800
                        }
                    },
                    "color": {
                        "value": "#9ca3af"
                    },
                    "shape": {
                        "type": "circle",
                        "stroke": {
                            "width": 0,
                            "color": "#000000"
                        }
                    },
                    "opacity": {
                        "value": 0.2,
                        "random": true,
                        "anim": {
                            "enable": true,
                            "speed": 0.5, // Slower animation
                            "opacity_min": 0.1,
                            "sync": false
                        }
                    },
                    "size": {
                        "value": 3,
                        "random": true,
                        "anim": {
                            "enable": true,
                            "speed": 1, // Slower animation
                            "size_min": 0.1,
                            "sync": false
                        }
                    },
                    "line_linked": {
                        "enable": true,
                        "distance": 150,
                        "color": "#6b7280",
                        "opacity": 0.2,
                        "width": 1
                    },
                    "move": {
                        "enable": true,
                        "speed": 0.8, // Slower movement
                        "direction": "none",
                        "random": true,
                        "straight": false,
                        "out_mode": "out",
                        "bounce": false,
                        "attract": {
                            "enable": false,
                            "rotateX": 600,
                            "rotateY": 1200
                        }
                    }
                },
                "interactivity": {
                    "detect_on": "canvas",
                    "events": {
                        "onhover": {
                            "enable": true,
                            "mode": "grab"
                        },
                        "onclick": {
                            "enable": true,
                            "mode": "push"
                        },
                        "resize": true
                    },
                    "modes": {
                        "grab": {
                            "distance": 140,
                            "line_linked": {
                                "opacity": 0.4
                            }
                        },
                        "push": {
                            "particles_nb": 2 // Push fewer particles
                        }
                    }
                },
                "retina_detect": true
            });

            const indexList = document.getElementById('indexList');
            const startBtn = document.getElementById('startBtn');
            const pauseBtn = document.getElementById('pauseBtn');
            const stopBtn = document.getElementById('stopBtn');
            const clearBtn = document.getElementById('clearBtn');
            const approvedCount = document.getElementById('approvedCount');
            const rejectedCount = document.getElementById('rejectedCount');
            const errorCount = document.getElementById('errorCount');
            const approvedTable = document.getElementById('approvedTable');
            const rejectedTable = document.getElementById('rejectedTable');
            const errorsTable = document.getElementById('errorsTable');
            const copyAllApproved = document.getElementById('copyAllApproved');
            const clearApproved = document.getElementById('clearApproved');
            const clearRejected = document.getElementById('clearRejected');
            const clearErrors = document.getElementById('clearErrors');
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');
            const progressBar = document.getElementById('progressBar');
            const toastContainer = document.getElementById('toast-container');
            const themeToggle = document.getElementById('themeToggle');
            const helpBtn = document.getElementById('helpBtn');

            let isRunning = false;
            let isPaused = false;
            let currentIndex = 0;
            let indices = [];
            let approved = [];
            let rejected = [];
            let errors = [];
            let checkInterval = null;
            let isDarkTheme = true;
            let currentRequest = null;
            let audioApproved = new Audio('live.mp3');

            // Theme toggle functionality
            themeToggle.addEventListener('click', function() {
                isDarkTheme = !isDarkTheme;
                themeToggle.classList.toggle('dark');
                
                if (isDarkTheme) {
                    themeToggle.querySelector('.theme-switch-toggle i').className = 'fas fa-moon';
                    document.documentElement.style.setProperty('--primary-bg', '#0f1115');
                    document.documentElement.style.setProperty('--secondary-bg', '#13161a');
                    document.documentElement.style.setProperty('--card-bg', 'rgba(31, 34, 39, 0.7)');
                    document.documentElement.style.setProperty('--card-bg-hover', 'rgba(37, 40, 46, 0.8)');
                    document.documentElement.style.setProperty('--text-primary', '#e5e7eb');
                    document.documentElement.style.setProperty('--text-secondary', '#9ca3af');
                } else {
                    themeToggle.querySelector('.theme-switch-toggle i').className = 'fas fa-sun';
                    document.documentElement.style.setProperty('--primary-bg', '#f3f4f6');
                    document.documentElement.style.setProperty('--secondary-bg', '#e5e7eb');
                    document.documentElement.style.setProperty('--card-bg', 'rgba(229, 231, 235, 0.7)');
                    document.documentElement.style.setProperty('--card-bg-hover', 'rgba(209, 213, 219, 0.8)');
                    document.documentElement.style.setProperty('--text-primary', '#111827');
                    document.documentElement.style.setProperty('--text-secondary', '#374151');
                }
                
                showToast('info', 'Tema alterado com sucesso!');
            });

            startBtn.addEventListener('click', startChecking);
            pauseBtn.addEventListener('click', pauseChecking);
            stopBtn.addEventListener('click', stopChecking);
            clearBtn.addEventListener('click', function() {
                showConfirmDialog('Limpar dados', 'Tem certeza que deseja limpar todos os dados?', function() {
                    clearAll();
                });
            });

            copyAllApproved.addEventListener('click', function() {
                if (approved.length === 0) {
                    showToast('warning', 'Não há cartões aprovados para copiar.');
                    return;
                }
                
                const approvedText = approved.map(item => `${item.index} | ${item.result}`).join('\n');
                navigator.clipboard.writeText(approvedText)
                    .then(() => {
                        showToast('success', 'Cartões aprovados copiados para a área de transferência!');
                    })
                    .catch(err => {
                        showToast('error', 'Erro ao copiar cartões.');
                        console.error('Erro ao copiar: ', err);
                    });
            });

            clearApproved.addEventListener('click', function() {
                if (approved.length === 0) {
                    showToast('warning', 'Não há cartões aprovados para limpar.');
                    return;
                }
                
                showConfirmDialog('Limpar aprovados', 'Tem certeza que deseja limpar todos os cartões aprovados?', function() {
                    approved = [];
                    updateApprovedTable();
                    updateCounters();
                    showToast('success', 'Cartões aprovados limpos com sucesso!');
                });
            });

            clearRejected.addEventListener('click', function() {
                if (rejected.length === 0) {
                    showToast('warning', 'Não há cartões reprovados para limpar.');
                    return;
                }
                
                showConfirmDialog('Limpar reprovados', 'Tem certeza que deseja limpar todos os cartões reprovados?', function() {
                    rejected = [];
                    updateRejectedTable();
                    updateCounters();
                    showToast('success', 'Cartões reprovados limpos com sucesso!');
                });
            });

            clearErrors.addEventListener('click', function() {
                if (errors.length === 0) {
                    showToast('warning', 'Não há erros para limpar.');
                    return;
                }
                
                showConfirmDialog('Limpar erros', 'Tem certeza que deseja limpar todos os erros?', function() {
                    errors = [];
                    updateErrorsTable();
                    updateCounters();
                    showToast('success', 'Erros limpos com sucesso!');
                });
            });

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));
                    
                    this.classList.add('active');
                    const tabId = this.getAttribute('data-tab');
                    document.getElementById(`${tabId}Content`).classList.add('active');
                });
            });

            helpBtn.addEventListener('click', function() {
                Swal.fire({
                    title: 'Ajuda',
                    html: `
                        <div style="text-align: left; margin-top: 1rem;">
                            <h4 style="margin-bottom: 0.5rem;">Como usar:</h4>
                            <ol style="padding-left: 1.5rem;">
                                <li>Cole sua lista de cartões no campo de texto</li>
                                <li>Clique em "Iniciar" para começar a verificação</li>
                            </ol>
                            <h4 style="margin: 1rem 0 0.5rem;">Formato da lista:</h4>
                            <p>Cada cartão deve estar em uma linha separada no formato:</p>
                            <pre style="background: rgba(0,0,0,0.1); padding: 0.5rem; border-radius: 4px;">número|mês|ano|cvv</pre>
                            <h4 style="margin: 1rem 0 0.5rem;">Contato:</h4>
                            <p>Grupo no Telegram: <a href="https://t.me/+AKUSKDnCVdIyZTVh" target="_blank">t.me/+AKUSKDnCVdIyZTVh</a></p>
                            <p>Suporte (Discord): <strong>opeccnv</strong></p>
                        </div>
                    `,
                    icon: 'info',
                    confirmButtonText: 'Entendi',
                    confirmButtonColor: '#4b5563',
                    background: isDarkTheme ? '#13161a' : '#f3f4f6',
                    color: isDarkTheme ? '#f7fafc' : '#2d3748'
                });
            });

            function startChecking() {
                if (isRunning && !isPaused) return;
                
                if (!isPaused) {
                    const list = indexList.value.trim();
                    if (list === '') {
                        showToast('error', 'Por favor, insira uma lista de cartões.');
                        return;
                    }
                    
                    indices = list.split('\n').filter(line => line.trim() !== '');
                    if (indices.length === 0) {
                        showToast('error', 'Nenhum cartão válido encontrado.');
                        return;
                    }
                    
                    currentIndex = 0;
                    updateProgressBar(0);
                }
                
                isRunning = true;
                isPaused = false;
                
                startBtn.disabled = true;
                pauseBtn.disabled = false;
                stopBtn.disabled = false;
                
                showToast('success', 'Verificação iniciada!');
                
                if (checkInterval) clearInterval(checkInterval);
                checkNext();
            }

            function pauseChecking() {
                if (!isRunning || isPaused) return;
                
                isPaused = true;
                pauseBtn.disabled = true;
                startBtn.disabled = false;
                
                if (currentRequest) {
                    currentRequest.abort();
                    currentRequest = null;
                }
                
                showToast('info', 'Verificação pausada.');
            }

            function stopChecking() {
                if (!isRunning) return;
                
                isRunning = false;
                isPaused = false;
                
                startBtn.disabled = false;
                pauseBtn.disabled = true;
                stopBtn.disabled = true;
                
                if (currentRequest) {
                    currentRequest.abort();
                    currentRequest = null;
                }
                
                currentIndex = 0;
                updateProgressBar(0);
                
                showToast('info', 'Verificação interrompida.');
            }

            function checkNext() {
                if (!isRunning || isPaused) return;
                
                if (currentIndex >= indices.length) {
                    stopChecking();
                    showToast('success', 'Verificação concluída!');
                    return;
                }
                
                const index = indices[currentIndex].trim();
                if (index === '') {
                    currentIndex++;
                    checkNext();
                    return;
                }
                
                // Check card via AJAX
                checkCardViaAjax(index);
            }

            function checkCardViaAjax(card) {
                const startTime = new Date();
                const encodedCard = encodeURIComponent(card);
                
                try {
                    currentRequest = new XMLHttpRequest();
                    const isLocal = ['localhost', '127.0.0.1'].includes(location.hostname);
                    const endpointBase = isLocal ? 'api.php?lista=' : '/api/check?lista=';
                    currentRequest.open('GET', endpointBase + encodedCard, true);
                    
                    currentRequest.onreadystatechange = function() {
                        if (this.readyState === 4) {
                            const endTime = new Date();
                            const responseTime = (endTime - startTime) / 1000;
                            
                            if (this.status === 200) {
                                processResponse(card, this.responseText, responseTime);
                            } else {
                                handleError(card, `Erro na requisição: ${this.status}`);
                            }
                            
                            currentRequest = null;
                            currentIndex++;
                            updateProgressBar((currentIndex / indices.length) * 100);
                            
                            // Add a small delay to prevent overwhelming the server
                            setTimeout(checkNext, 500);
                        }
                    };
                    
                    currentRequest.onerror = function() {
                        handleError(card, "Erro de conexão");
                        currentRequest = null;
                        currentIndex++;
                        updateProgressBar((currentIndex / indices.length) * 100);
                        setTimeout(checkNext, 500);
                    };
                    
                    currentRequest.send();
                } catch (error) {
                    handleError(card, error.message);
                    currentIndex++;
                    updateProgressBar((currentIndex / indices.length) * 100);
                    setTimeout(checkNext, 500);
                }
            }

            function processResponse(card, response, responseTime) {
                // Normalize response to handle any whitespace issues and make case-insensitive
                const normalizedResponse = response.replace(/\s+/g, ' ').trim().toUpperCase();
                
                // Check if response contains APROVADO (approved) or REPROVADO (rejected)
                // api.php returns: <span class="badge badge-success">✅ APROVADO</span> cc|mes|ano|cvv | mensagem
                const hasAprovada = normalizedResponse.includes('APROVADO') || response.includes('APROVADO');
                const hasReprovada = normalizedResponse.includes('REPROVADO') || response.includes('REPROVADO');
                
                // Determine status - prioritize explicit APROVADA/REPROVADA text
                let isApproved = false;
                let isRejected = false;
                
                // Check for APROVADA first (most reliable indicator)
                if (hasAprovada) {
                    isApproved = true;
                } 
                // Then check for REPROVADA
                else if (hasReprovada) {
                    isRejected = true;
                } 
                // Fallback: check badge classes if text not found
                else {
                    if (response.includes('badge-success') || response.includes('badge badge-success')) {
                        isApproved = true;
                    } else if (response.includes('badge-danger') || response.includes('badge badge-danger')) {
                        isRejected = true;
                    }
                }
                
                if (isApproved) {
                    // Extract the message after the card info
                    // Format: APROVADO cc|mes|ano|cvv | mensagem
                    let match = response.match(/\|\s*<span[^>]*>([^<]+)<\/span>/);
                    if (!match) {
                        match = response.match(/APROVADO[^|]*\|[^|]*\|[^|]*\|[^|]*\s*\|\s*([^<]+?)(?:<|$)/);
                    }
                    const result = match ? match[1].trim() : "Pagamento processado com sucesso";
                    
                    approved.push({
                        index: card,
                        result: `${result} | Tempo: ${responseTime.toFixed(1)}s`
                    });
                    
                    // Tocar som quando aprovada
                    try {
                        audioApproved.currentTime = 0;
                        audioApproved.play().catch(err => console.log('Erro ao tocar som:', err));
                    } catch (e) {
                        console.log('Som não disponível');
                    }
                    
                    updateApprovedTable();
                } else if (isRejected) {
                    // Extract the message after the card info
                    // Format: REPROVADO cc|mes|ano|cvv | mensagem
                    let match = response.match(/\|\s*<span[^>]*>([^<]+)<\/span>/);
                    if (!match) {
                        match = response.match(/REPROVADO[^|]*\|[^|]*\|[^|]*\|[^|]*\s*\|\s*([^<]+?)(?:<|$)/);
                    }
                    const reason = match ? match[1].trim() : "Reprovado";
                    
                    rejected.push({
                        index: card,
                        reason: `${reason} | Tempo: ${responseTime.toFixed(1)}s`
                    });
                    
                    updateRejectedTable();
                } else {
                    // If we can't determine, treat as error and log the response for debugging
                    console.error('Resposta não reconhecida:', response);
                    handleError(card, "Resposta inválida da API: " + response.substring(0, 150));
                }
                
                updateCounters();
            }

            function handleError(card, errorMessage) {
                errors.push({
                    index: card,
                    error: errorMessage
                });
                
                updateErrorsTable();
                updateCounters();
            }

            function updateApprovedTable() {
                if (approved.length === 0) {
                    approvedTable.innerHTML = '<tr><td colspan="3" class="empty-message">Nenhum cartão aprovado ainda.</td></tr>';
                    return;
                }
                
                let html = '';
                approved.forEach((item, index) => {
                    html += `
                        <tr>
                            <td>${item.index}</td>
                            <td>${item.result}</td>
                            <td class="action-icons">
                                <div class="action-icon copy-icon" data-index="${index}" title="Copiar">
                                    <i class="fas fa-copy"></i>
                                </div>
                                <div class="action-icon delete-icon" data-index="${index}" title="Excluir">
                                    <i class="fas fa-trash-alt"></i>
                                </div>
                            </td>
                        </tr>
                    `;
                });
                
                approvedTable.innerHTML = html;
                
                document.querySelectorAll('#approvedTable .copy-icon').forEach(icon => {
                    icon.addEventListener('click', function() {
                        const index = this.getAttribute('data-index');
                        navigator.clipboard.writeText(`${approved[index].index} | ${approved[index].result}`)
                            .then(() => {
                                showToast('success', 'Cartão e resultado copiados!');
                            })
                            .catch(err => {
                                showToast('error', 'Erro ao copiar cartão.');
                                console.error('Erro ao copiar: ', err);
                            });
                    });
                });
                
                document.querySelectorAll('#approvedTable .delete-icon').forEach(icon => {
                    icon.addEventListener('click', function() {
                        const index = this.getAttribute('data-index');
                        approved.splice(index, 1);
                        updateApprovedTable();
                        updateCounters();
                        showToast('success', 'Cartão removido com sucesso!');
                    });
                });
            }

            function updateRejectedTable() {
                if (rejected.length === 0) {
                    rejectedTable.innerHTML = '<tr><td colspan="3" class="empty-message">Nenhum cartão reprovado ainda.</td></tr>';
                    return;
                }
                
                let html = '';
                rejected.forEach((item, index) => {
                    html += `
                        <tr>
                            <td>${item.index}</td>
                            <td>${item.reason}</td>
                            <td class="action-icons">
                                <div class="action-icon delete-icon" data-index="${index}" title="Excluir">
                                    <i class="fas fa-trash-alt"></i>
                                </div>
                            </td>
                        </tr>
                    `;
                });
                
                rejectedTable.innerHTML = html;
                
                document.querySelectorAll('#rejectedTable .delete-icon').forEach(icon => {
                    icon.addEventListener('click', function() {
                        const index = this.getAttribute('data-index');
                        rejected.splice(index, 1);
                        updateRejectedTable();
                        updateCounters();
                        showToast('success', 'Cartão removido com sucesso!');
                    });
                });
            }

            function updateErrorsTable() {
                if (errors.length === 0) {
                    errorsTable.innerHTML = '<tr><td colspan="3" class="empty-message">Nenhum erro encontrado ainda.</td></tr>';
                    return;
                }
                
                let html = '';
                errors.forEach((item, index) => {
                    html += `
                        <tr>
                            <td>${item.index}</td>
                            <td>${item.error}</td>
                            <td class="action-icons">
                                <div class="action-icon delete-icon" data-index="${index}" title="Excluir">
                                    <i class="fas fa-trash-alt"></i>
                                </div>
                            </td>
                        </tr>
                    `;
                });
                
                errorsTable.innerHTML = html;
                
                document.querySelectorAll('#errorsTable .delete-icon').forEach(icon => {
                    icon.addEventListener('click', function() {
                        const index = this.getAttribute('data-index');
                        errors.splice(index, 1);
                        updateErrorsTable();
                        updateCounters();
                        showToast('success', 'Erro removido com sucesso!');
                    });
                });
            }

            function updateCounters() {
                approvedCount.textContent = approved.length;
                rejectedCount.textContent = rejected.length;
                errorCount.textContent = errors.length;
            }

            function clearAll() {
                indexList.value = '';
                approved = [];
                rejected = [];
                errors = [];
                currentIndex = 0;
                isRunning = false;
                isPaused = false;
                
                updateApprovedTable();
                updateRejectedTable();
                updateErrorsTable();
                updateCounters();
                updateProgressBar(0);
                
                startBtn.disabled = false;
                pauseBtn.disabled = true;
                stopBtn.disabled = true;
                
                showToast('success', 'Todos os dados foram limpos!');
            }

            function updateProgressBar(percentage) {
                progressBar.style.width = `${percentage}%`;
            }

            // Toast notification using SweetAlert2
            function showToast(icon, message) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    background: isDarkTheme ? '#231c34' : '#f8f7fc',
                    color: isDarkTheme ? '#f7fafc' : '#2d3748'
                })
                
                Toast.fire({
                    icon: icon,
                    title: message
                })
            }

            // Confirmation dialog using SweetAlert2
            function showConfirmDialog(title, text, confirmCallback) {
                Swal.fire({
                    title: title,
                    text: text,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#6b46c1',
                    cancelButtonColor: '#a0aec0',
                    confirmButtonText: 'Sim',
                    cancelButtonText: 'Cancelar',
                    background: isDarkTheme ? '#231c34' : '#f8f7fc',
                    color: isDarkTheme ? '#f7fafc' : '#2d3748'
                }).then((result) => {
                    if (result.isConfirmed && confirmCallback) {
                        confirmCallback();
                    }
                })
            }
        });
    </script>

</body></html>
