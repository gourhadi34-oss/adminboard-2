     <style>
         /* Sidebar default */
         .sidebar-container {
             background: #fff;
             transition: all 0.3s ease;
         }

         /* Menu icon style */
         .ceated i.ri-menu-line {
             font-size: 24px;
             cursor: pointer;
             margin-right: 10px;
         }

            .logo img{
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
             .sidebar-container {
                 position: fixed;
                 top: 0;
                 left: -250px;
                 z-index: 1000;
                 box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
             }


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


         }

         /* Table wrapper */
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

         /* Responsive breakpoints */
    
     </style>