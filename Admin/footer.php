</div> <!-- End .wrapper -->

<!-- Sidebar Toggle Script -->
<script>
    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("collapsed");


        document.addEventListener("DOMContentLoaded", function () {
            const categorySelect = document.getElementById("category_id");
            const productCodeInput = document.getElementById("product_code");
            const productNumberInput = document.getElementById("product_number");

            categorySelect.addEventListener("change", function () {
                const selectedText = this.options[this.selectedIndex].text.toLowerCase().trim();
                let productCode = "";

                switch (selectedText) {
                    case "arts": productCode = "10"; break;
                    case "gift articles": productCode = "11"; break;
                    case "greeting cards": productCode = "12"; break;
                    case "dolls": productCode = "13"; break;
                    case "files": productCode = "14"; break;
                    case "hand bags": productCode = "15"; break;
                    case "wallets": productCode = "16"; break;
                    case "beauty products": productCode = "17"; break;
                    case "stationery": productCode = "18"; break;
                    default: productCode = "99"; // fallback
                }

                // Generate random 5-digit number
                const productNumber = Math.floor(10000 + Math.random() * 90000);

                // Fill inputs
                productCodeInput.value = productCode;
                productNumberInput.value = productNumber;
            });
        });
    }


    function validateForm() {
        const newPass = document.getElementById('new_password').value.trim();
        const confirmPass = document.getElementById('confirm_password').value.trim();
        if (newPass !== confirmPass) {
            alert("New password and confirm password do not match!");
            return false;
        }
        return true;
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>

</html>