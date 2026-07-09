<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Enterprise OS | Dashboard</title>
    <!-- Google Fonts: Geist for premium typography -->
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&amp;display=swap" rel="stylesheet" />
    <!-- Material Symbols Outlined -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-tertiary": "#ffffff",
                        "on-primary": "#ffffff",
                        "surface-container-low": "#f3f3fe",
                        "on-primary-fixed": "#00174b",
                        "primary": "#004ac6",
                        "tertiary": "#943700",
                        "inverse-on-surface": "#f0f0fb",
                        "on-secondary-container": "#57657b",
                        "on-primary-fixed-variant": "#003ea8",
                        "outline": "#737686",
                        "on-error": "#ffffff",
                        "secondary-fixed": "#d5e3fd",
                        "inverse-surface": "#2e3039",
                        "on-background": "#191b23",
                        "on-secondary": "#ffffff",
                        "primary-container": "#2563eb",
                        "on-secondary-fixed": "#0d1c2f",
                        "error-container": "#ffdad6",
                        "surface-variant": "#e1e2ed",
                        "tertiary-fixed": "#ffdbcd",
                        "surface-container-high": "#e7e7f3",
                        "on-tertiary-fixed": "#360f00",
                        "surface-container": "#ededf9",
                        "on-error-container": "#93000a",
                        "tertiary-container": "#bc4800",
                        "outline-variant": "#c3c6d7",
                        "background": "#faf8ff",
                        "on-tertiary-container": "#ffede6",
                        "error": "#ba1a1a",
                        "on-tertiary-fixed-variant": "#7d2d00",
                        "primary-fixed-dim": "#b4c5ff",
                        "surface-tint": "#0053db",
                        "surface-container-lowest": "#ffffff",
                        "on-surface-variant": "#434655",
                        "primary-fixed": "#dbe1ff",
                        "surface-container-highest": "#e1e2ed",
                        "surface": "#faf8ff",
                        "on-primary-container": "#eeefff",
                        "secondary-container": "#d5e3fd",
                        "secondary": "#515f74",
                        "surface-dim": "#d9d9e5",
                        "tertiary-fixed-dim": "#ffb596",
                        "on-surface": "#191b23",
                        "secondary-fixed-dim": "#b9c7e0",
                        "inverse-primary": "#b4c5ff",
                        "surface-bright": "#faf8ff",
                        "on-secondary-fixed-variant": "#3a485c"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "container-max": "1440px",
                        "xs": "4px",
                        "lg": "24px",
                        "base": "4px",
                        "xl": "48px",
                        "md": "16px",
                        "sm": "8px",
                        "sidebar-width": "260px"
                    },
                    "fontFamily": {
                        "label-md": ["Geist"],
                        "mono-sm": ["Geist"],
                        "headline-md": ["Geist"],
                        "headline-lg-mobile": ["Geist"],
                        "display-lg": ["Geist"],
                        "body-lg": ["Geist"],
                        "headline-lg": ["Geist"],
                        "body-md": ["Geist"]
                    },
                    "fontSize": {
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "500" }],
                        "mono-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }],
                        "headline-md": ["20px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "display-lg": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Geist', sans-serif;
            background-color: #faf8ff;
            /* Theme background */
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .surface-elevation-1 {
            box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.05), 0px 10px 15px -3px rgba(0, 0, 0, 0.02);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
    </style>
</head>