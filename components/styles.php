<link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: serif;
        background: #fff;
        margin: 0;
        padding: 0;
    }

    /* ✅ Header CSS */
    .header {
        position: fixed;
        /* Top par fix ho jayega */
        background-color: white;
        top: 0;
        left: 0;
        right: 0;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        border-bottom: 1px solid #eee;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        margin-left: 240px;
        z-index: 1000;
    }

    /* Left Section */
    .header-left .logo img {
        height: 40px;
    }

    /* Right Section */
    .header-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .main {
        display: flex;
        height: 100vh;
    }

    .main-content {
        width: 83%;

    }

    /* deshboard -,. */
    .welcome-box {
        background: #fff;
        display: inline-block;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding: 22px;

    }

    .welcome-box h1 {
        font-size: 28px;
        text-align: center;

    }

    .welcome-box p {
        font-size: 16px;
        color: #555;
        text-align: center;
    }

    .main-content {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
    }

    .card {

        max-width: 935px;
        margin: auto;
        background: #fff;
        border-radius: 12px;
        padding: 20px 30px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    .card h2 {
        margin: 0 0 10px;
        font-size: 20px;
        color: #333;
    }

    .card p {
        margin: 0 0 20px;
        color: #666;
        font-size: 14px;
    }

    /* Graph wrapper */
    .graph {
        display: flex;
        align-items: flex-end;
        gap: 18px;
        height: 240px;
        position: relative;
        border-left: 2px solid #e1e5ec;
        border-bottom: 2px solid #e1e5ec;
        padding: 10px;
    }

    /* y-axis labels */
    .graph::before {

        position: absolute;
        left: -38px;
        top: 0;
        bottom: 0;
        white-space: pre-line;
        font-size: 12px;
        color: #777;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-align: right;
    }

    .bar {
        --value: 60;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        position: relative;
    }

    .bar div {
        width: 100%;
        height: calc(var(--value) * 1%);
        background: linear-gradient(135deg, #6c63ff, #00c6ff);
        border-radius: 6px;
        transition: 0.4s;
    }

    .bar:hover div {
        opacity: 0.8;
        transform: scaleY(1.05);
    }

    .bar span {
        margin-top: 6px;
        font-size: 13px;
        color: #333;
    }

    /* line effect connecting bars */
    .graph-line {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 3px;
        ;
        height: 100%;
        pointer-events: none;
    }

    .graph-line svg {
        width: 100%;
        height: 100%;
    }

    .graph-line path {
        fill: none;
        stroke: #ff7c43;
        stroke-width: 2;
        stroke-dasharray: 5 4;
    }

    /* desboard closed */
    /* Sidebar default */
    .sidebar-container {
        width: 240px;
        background: linear-gradient(180deg, #1e293b, #0f172a);
        color: #fff;
        min-height: 100vh;
        padding: 10px 0;
        position: fixed;
        top: 0;
        left: 0;
        transition: all 0.3s ease;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
    }

    .sidebar {
        margin: 0;
        padding: 0;

        height: 100%;
        overflow: auto;

        padding-right: 5px;
    }

    .sidebar a {
        display: block;
        color: black;
        padding: 15px;
        text-decoration: none;
    }

    .sidebar-container .logo {
        text-align: center;
        margin-bottom: 20px;
        border-bottom: 1px solid #ffffffff;
    }

    .sidebar-container .logo img {
        max-width: 120px;
        /* ✅ logo ko fixed size */
        height: auto;
    }

    .sidebar-container a {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        text-decoration: none;
        color: #cbd5e1;
        font-size: 15px;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .sidebar-container a i {
        margin-right: 12px;
        font-size: 18px;
    }

    /* ✅ hover effect smooth */
    .sidebar-container a:hover {
        background: #334155;
        color: #fff;

    }

    .sidebar-container a.active {
        background: #2563eb;
        color: #fff;
    }

    .active a img {
        width: 49px;

    }

    .table-form {
        width: 100%;
        overflow-x: auto;
        /* Scroll aayega jab table bada ho */
        -webkit-overflow-scrolling: touch;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    /* Table style */
    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
        /* force horizontal scroll on small screens */
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
        font-size: 14px;
        white-space: nowrap;
        /* prevent text wrapping */
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    /* Table ke andar input, select, textarea responsive */
    td input,
    td select,
    td textarea {
        width: 100%;
        padding: 6px;
        box-sizing: border-box;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 13px;
    }

    textarea {
        width: 100%;
    }

    /* title--- */

    .ceated {
        color: black;
        text-decoration: none;
        padding: 10px;
    }

    #closeSidebar {
        display: none;
        /* desktop by default hidden */
    }

    .ceated a {
        color: black;
        text-decoration: none;

    }

    .container {
        padding: 6px;
    }

    /* manage user */
    .table-form {
        margin-top: 40px;
        background: #fff;
        display: inline-block;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding: 22px;
    }


    .form-container {
        margin-top: 30px;
        background: #fff;
        display: inline-block;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding: 22px;
    }

    .two-group {
        display: flex;
        gap: 1px;
    }

    .form-group {
        flex: 1;
        padding: 8px;
        /* each will take equal space */
    }

    .form-group input {
        width: 100%;
    }

    .form-group input {
        height: 35px;
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid rgba(170, 170, 170, 1);
    }

    .form-group select {
        height: 35px;
        width: 100%;
        padding: 5px;
        border-radius: 5px;
        border: 1px solid rgba(170, 170, 170, 1);
    }

    .button-group {
        display: flex;
        justify-content: center;
        margin-top: 15px;
    }

    .button-group button {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        color: white;
        font-size: 16px;
        font-weight: bold;
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    }

    .button-group button:hover {
        background: linear-gradient(135deg, #43e97b, #38f9d7);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.25);
    }

    .button-group button:active {
        transform: translateY(1px);
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
    }

    /* Menu icon style */
    .ceated i.ri-menu-line {
        font-size: 24px;
        cursor: pointer;
        margin-right: 10px;
    }

    .logo img {
        width: 100%;
    }

    /* By default hide on desktop */
    #menuToggle {
        display: none;
        font-size: 24px;
        cursor: pointer;
    }

    /* Mobile ke liye hidden */
    @media (max-width: 768px) {
        


        .form-group textarea {
            width: 100%;
        }

        .sidebar-container.active {
            left: 0;
            /* show */
        }

        .main-content {
            width: 100%;
        }

        .ceated i.ri-menu-line {
            display: block;
        }

        /* Show close icon inside sidebar on mobile */
        #closeSidebar {
            display: block;
        }

        .table-container {
            width: 100%;
            max-height: 300px;
            /* vertical scroll ke liye height fix karo */
            overflow-y: auto;
            /* vertical scroll */
            overflow-x: auto;
            /* horizontal scroll */
            border: 1px solid #ddd;
        }

        /* Aapka existing style */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: center;
            font-size: medium;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .two-group {
            flex-direction: column;
            gap: 0;
        }

        .form-group {
            padding: 5px 0;
        }

        th,
        td {
            font-size: 12px;
            padding: 6px;
        }

        td input,
        td select,
        td textarea {
            font-size: 12px;
            padding: 5px;
        }

        #menuToggle {
            display: block;


        }
        .header-left {
              display: none;
        }
        .sidebar .logo img {
    max-width: 120px;
    height: auto;
    display: block;
    margin: 0 auto;
}

        .header {
            position: fixed;
            /* Top par fix ho jayega */
            top: 0;
            
          right: -19px;
            height: 60px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            border-bottom: 1px solid #eee;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            margin-left: 240px;
            z-index: 1000;
        }

        .header {
            margin-left: 0;
            /* Sidebar collapse hone par header full width */
            width: 100%;
        }


    }
</style>