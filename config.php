<?php
/**
 * OPUS AUTOMATION - Configuration & Data Provider
 * PHP 8.2+ Compatible
 */

// Site Global Metadata
define('SITE_NAME', 'Opus Automation');
define('SITE_TAGLINE', 'Smart Industrial Automation Solutions');
define('SITE_EMAIL', 'sales.opuseng@gmail.com');
define('SITE_ADDRESS', 'B-86, Madhuram Industrial Estate, B/h. Sahjanand Business Park, S.P. Ring Road, Kathawada, Ahmedabad - 382430, Gujarat, India.');

// Contact Persons
$contact_persons = [
    [
        'name' => 'Gautam Bodar',
        'phone' => '+91 9998121611',
        'phone_raw' => '+919998121611'
    ],
    [
        'name' => 'Kavirajsinh Zala',
        'phone' => '+91 7984931579',
        'phone_raw' => '+917984931579'
    ]
];

// Key Statistics
$company_stats = [
    ['number' => '500+', 'label' => 'Projects Delivered'],
    ['number' => '15+', 'label' => 'Years Experience'],
    ['number' => '99.9%', 'label' => 'System Uptime'],
    ['number' => '24/7', 'label' => 'Technical Support']
];

// Product Catalog Data Array
$products_catalog = [
    'plc-panel' => [
        'id' => 'plc-panel',
        'title' => 'PLC Control Panels',
        'category' => 'control-panels',
        'category_name' => 'Control Panels',
        'image' => 'assets/images/plc_panel.jpg',
        'short_desc' => 'Custom-designed Programmable Logic Controller (PLC) panels with Siemens, Allen-Bradley, and Schneider automation integration.',
        'overview' => 'Our Programmable Logic Controller (PLC) panels are precision-engineered to automate complex industrial manufacturing workflows. We integrate top-tier hardware from Siemens, Allen-Bradley, and Schneider Electric.',
        'features' => [
            'High-density I/O wiring with color-coded terminal blocks',
            'Custom human-machine interface (HMI) screen integration',
            'Surge protection, isolation transformers & emergency stop relays',
            'Fully tested according to IEC/EN 61439 standards'
        ],
        'applications' => 'Automotive assembly lines, Pharmaceutical packaging, Water treatment plants, Textile machinery.'
    ],
    'electrical-panel' => [
        'id' => 'electrical-panel',
        'title' => 'Electrical Control Panels',
        'category' => 'control-panels',
        'category_name' => 'Control Panels',
        'image' => 'assets/images/electrical_panel.jpg',
        'short_desc' => 'Robust Power Control Centers (PCC) and Motor Control Centers (MCC) for seamless power distribution & AC/DC drive management.',
        'overview' => 'Heavy-duty Power Control Centers (PCC) and Motor Control Centers (MCC) designed for reliable power distribution, VFD motor speed regulation, and thermal protection in high-voltage industrial plants.',
        'features' => [
            'Busbar capacity up to 4000A with high breaking capacity breakers',
            'Dual compartment isolation for safety during maintenance',
            'Integrated AC/DC drives with dynamic heat dissipation fans',
            'IP55/IP65 ingress protection for harsh factory environments'
        ],
        'applications' => 'Steel mills, Cement manufacturing, Chemical processing, Power generation plants.'
    ],
    'hmi-system' => [
        'id' => 'hmi-system',
        'title' => 'HMI Systems',
        'category' => 'monitoring',
        'category_name' => 'Monitoring & SCADA',
        'image' => 'assets/images/hmi_system.jpg',
        'short_desc' => 'Intuitive Human Machine Interfaces with vibrant touch displays for real-time process monitoring, parameter tuning, and alarms.',
        'overview' => 'Interactive Human-Machine Interfaces featuring ultra-responsive industrial touch displays. Empowers operators with real-time visual feedback, alarm tracking, and parameter adjustment.',
        'features' => [
            'Vibrant TFT touch screens ranging from 7" to 21.5"',
            'Supports Profinet, Modbus TCP, Ethernet/IP, and Serial protocols',
            'Historical data logging & graphical trending views',
            'User permission access control and audit trail logging'
        ],
        'applications' => 'Batch processing, CNC machine monitoring, Food & beverage production lines.'
    ],
    'scada-solution' => [
        'id' => 'scada-solution',
        'title' => 'SCADA Solutions',
        'category' => 'monitoring',
        'category_name' => 'Monitoring & SCADA',
        'image' => 'assets/images/scada_solution.jpg',
        'short_desc' => 'Enterprise Supervisory Control and Data Acquisition systems for plant-wide telemetry, automated reports, and remote management.',
        'overview' => 'Comprehensive Supervisory Control and Data Acquisition software platforms offering centralized plant-wide monitoring, historical database archival, and predictive maintenance telemetry.',
        'features' => [
            'Custom 3D process visualizer and interactive mimicked diagrams',
            'Automated report generation (PDF, Excel, SQL server export)',
            'SMS & Email alert notification gateway for critical event triggers',
            'Web browser and mobile remote monitoring support'
        ],
        'applications' => 'Multi-site factory telemetry, Oil & Gas pipelines, Smart grid monitoring, Water distribution networks.'
    ],
    'industrial-sensors' => [
        'id' => 'industrial-sensors',
        'title' => 'Industrial Sensors',
        'category' => 'sensors-drives',
        'category_name' => 'Sensors & Motion',
        'image' => 'assets/images/industrial_sensors.jpg',
        'short_desc' => 'High-precision photoelectric, inductive proximity, pressure, and temperature sensors for precise automated process feedback.',
        'overview' => 'High-accuracy industrial sensing components including photoelectric, inductive proximity, ultrasonic, pressure transducers, and optical encoders for real-time automation feedback.',
        'features' => [
            'IO-Link smart digital communication enabled',
            'Heavy-duty stainless steel or nickel-plated brass housing',
            'Sub-millimeter sensing precision with high switching speeds',
            'Vibration and electromagnetic interference (EMI) resistant'
        ],
        'applications' => 'Robotic pick-and-place, Conveyor material tracking, Fluid pressure regulation, Safety light curtains.'
    ],
    'servo-drives' => [
        'id' => 'servo-drives',
        'title' => 'Servo Drives',
        'category' => 'sensors-drives',
        'category_name' => 'Sensors & Motion',
        'image' => 'assets/images/scada_solution.jpg',
        'short_desc' => 'Advanced motion control AC Servo Drives for multi-axis position accuracy, high torque dynamics, and energy efficiency.',
        'overview' => 'Advanced AC Servo Motors and Drive Controllers delivering high-dynamic acceleration, precise multi-axis positioning control, and energy efficient motion response.',
        'features' => [
            'High-speed EtherCAT, CANopen, and Profinet motion control interface',
            'Sub-micron positioning encoder feedback resolution',
            'Integrated Safe Torque Off (STO) SIL3 safety level',
            'Auto-tuning algorithms for anti-vibration motion damping'
        ],
        'applications' => 'Robotic arms, CNC machining centers, High-speed packaging machinery, Semiconductor manufacturing.'
    ]
];

// About Us Features
$about_features = [
    [
        'icon' => 'fas fa-users-cog',
        'title' => 'Experienced Team',
        'desc' => 'Certified automation engineers with expertise across Siemens, Rockwell Allen-Bradley, ABB, and Schneider platforms.'
    ],
    [
        'icon' => 'fas fa-award',
        'title' => 'Quality Products',
        'desc' => 'Built using top-grade industrial components adhering strictly to international safety and durability standards.'
    ],
    [
        'icon' => 'fas fa-headset',
        'title' => 'Fast Support',
        'desc' => '24/7 dedicated technical support, emergency troubleshooting, and rapid spare parts dispatch to ensure high uptime.'
    ],
    [
        'icon' => 'fas fa-sliders-h',
        'title' => 'Custom Automation',
        'desc' => 'Tailor-made control panel fabrication and SCADA software custom built to fit your unique factory requirements.'
    ]
];

// Utility Helper Functions
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}
