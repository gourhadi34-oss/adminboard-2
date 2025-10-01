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
    }

    .main {
        display: flex;
        height: 100vh;
    }

   /* Sidebar */


    /* Close button */
    #closeSidebar {
        display: none;
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 22px;
        cursor: pointer;
        color: #fff;
    }

    /* Mobile Menu Toggle */
    #menuToggle {
        display: none;
        font-size: 24px;
        cursor: pointer;
        margin: 10px;
    }

    /* Main content */
    .main-content {
        margin-left: 240px;
        width: calc(100% - 240px);
        padding: 1rem;
        transition: all 0.3s ease;
    }

    /* Card */
    .card-container {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .welcome-box {
        flex: 1;
        min-width: 250px;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        position: relative;
    }

    .welcome-box h1 {
        font-size: 32px;
        margin: 10px 0;
    }

    .welcome-box p {
        margin: 4px 0;
        font-size: 14px;
        color: #555;
    }

    .cart-icon {
        width: 35px;
        height: 35px;
        border-radius: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #fff;
        font-size: 22px;
        position: absolute;
        top: 20px;
        right: 20px;
    }

    /* Table */
    .table-form {
        background: #fff;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding: 22px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
        font-size: 14px;
        white-space: nowrap;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    td input, td select, td textarea {
        width: 100%;
        padding: 6px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 13px;
    }

    /* Form */
    .form-container {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        padding: 22px;
    }

    .two-group {
        display: flex;
        gap: 1rem;
    }

    .form-group {
        flex: 1;
    }

    .form-group input,
    .form-group select {
        height: 35px;
        width: 100%;
        padding: 8px;
        border-radius: 5px;
        border: 1px solid #aaa;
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
    }


/* Search Box */
.search-box {
    display: flex;
    align-items: center;
    border: 1px solid #ddd;
    padding: 5px 10px;
    border-radius: 20px;
    background: #f9f9f9;
}
.search-box input {
    border: none;
    outline: none;
    background: transparent;
    padding: 5px;
    width: 150px;
}
.search-box i {
    color: #555;
    cursor: pointer;
}

/* Icons */
.icon-box {
    position: relative;
    cursor: pointer;
    font-size: 20px;
    color: #333;
}
.icon-box .badge {
    position: absolute;
    top: -5px;
    right: -8px;
    background: red;
    color: #fff;
    font-size: 12px;
    border-radius: 50%;
    padding: 2px 5px;
}

/* User Info */
.user-info {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}
.user-info img {
    width: 35px;
    height: 35px;
    border-radius: 50%;
}
.user-info span {
    font-weight: 600;
    color: #333;
}

/* Mobile Menu Toggle */
#menuToggle {
    display: none;
    font-size: 26px;
    cursor: pointer;
    margin-right: 15px;
    color: #1e293b;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    /* Sidebar default hide */
    .sidebar-container {
        position: fixed;
        left: -240px;
        top: 0;
        height: 100vh;
        z-index: 999;
    }

    /* Show Sidebar when active */
    .sidebar-container.active {
        left: 0;
    }

    /* Menu icon show on mobile */
    #menuToggle {
        display: block;
    }

    /* Main content full width */
    .main-content {
        margin-left: 0;
        width: 100%;
    }
}


</style>
