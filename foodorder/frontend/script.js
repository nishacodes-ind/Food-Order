const searchInput=document.querySelector(".search input");
const searchSelect = document.querySelector(".select-all");
const foodBoxes = document.querySelectorAll(".box");

searchInput.addEventListener("input",filterFoods);
searchSelect.addEventListener("change",filterFoods);

function filterFoods(){
    const searchText = searchInput.value.toLowerCase();
    const category = searchSelect.value.toLowerCase();

    foodBoxes.forEach (box=>{
        const title = box.querySelector("h2").innerText.toLowerCase();
        const matchSearch = title.includes(searchText);
        const matchesCategory =
        category === "all" ||
        (category === "veg" && ["pulao", "pasta", "sandwich", "spanchi", "ice-cream", "drink"].includes(title)) ||
        (category === "non-veg" && ["burger", "biryani"].includes(title));
        if(matchSearch && matchesCategory){
            box.style.display = "block";
        }else{
            box.style.display = "none";
        }
    });}
 const seeMoreLinks = document.querySelectorAll(".box a");

    seeMoreLinks.forEach(link => {
        link.style.cursor = "pointer";

        link.addEventListener("click", function () {
            const foodName = this.parentElement.querySelector("h2").innerText;
            alert("You selected " + foodName + " 🍽️");
        });
    });
    const navItems = document.querySelectorAll(".nav-ops p");

    navItems.forEach(item => {
        item.style.cursor = "pointer";

        item.addEventListener("click", function () {
            const text = this.innerText;

            if (text === "MENU") {
                document.getElementById("shopping").scrollIntoView({
                    behavior: "smooth"
                });
            }

            if (text === "HOME") {
                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            }

            if (text === "CONTACT") {
                alert("Contact us at: quickeats@email.com 📞");
            }

            if (text === "ABOUT") {
                alert("QuickEats delivers delicious food fast and fresh! 🚀");
            }
        });
    });

    const instagram = document.querySelector(".fa-instagram");
    const whatsapp = document.querySelector(".fa-whatsapp");
    const youtube = document.querySelector(".fa-youtube");
    const twitter = document.querySelector(".fa-twitter");

    instagram.addEventListener("click", function () {
        alert("Opening our Instagram page!");
    });

    whatsapp.addEventListener("click", function () {
        alert("Whatsapp number adding soon!");
    });

    youtube.addEventListener("click", function () {
        alert("Opening our YouTube channel ▶️");
    });
    twitter.addEventListener("click", function () {
        alert("Opening our Twitter page!");
    });
