<script>
document.querySelectorAll("nav ul li > a").forEach(item => {
    item.addEventListener("click", function (e) {
        let dropdown = this.nextElementSibling;

        // Nếu có dropdown thì toggle
        if (dropdown && dropdown.tagName === "UL") {
            e.preventDefault();
            dropdown.style.display = (dropdown.style.display === "block") ? "none" : "block";
        }
    });
});
</script>


</body>
</html>