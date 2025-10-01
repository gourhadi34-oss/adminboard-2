 <script>
        const menuToggle = document.getElementById("menuToggle");
        const sidebar = document.querySelector(".sidebar-container");

        menuToggle.addEventListener("click", () => {
            sidebar.classList.toggle("active");
        });

  const closeBtn = document.getElementById("closeSidebar");
 

  // close button pe click karne par sidebar band ho jayega
  closeBtn.addEventListener("click", () => {
    sidebar.classList.remove("active");
  });
  
</script>
<!-- graph
 -->
