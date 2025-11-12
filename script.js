const searchBox = document.getElementById("search-box");
const products = document.querySelectorAll(".product");
const admin = document.getElementById('admin-id');
function productDisplay() {
  const term = searchBox.value.toLowerCase();
  products.forEach((product) => {
    const name = product.querySelector(".name").textContent.toLowerCase();
    console.log(name);
    if (name.includes(term)) {
      product.style.display = "block";
    } else {
      product.style.display = "none";
    }
  });
  searchBox.value = "";
}


admin.addEventListener('click',function(){
  window.location.href = 'addproduct.php';
})