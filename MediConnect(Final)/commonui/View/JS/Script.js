// ===================================
// HOMEPAGE NAVIGATION
// ===================================

function active_nav()
{
    let Links = document.querySelectorAll(".topnav a");
    let CurrentSection = window.location.hash;

    for(let i = 0; i < Links.length; i++)
    {
        let Link = Links[i];
        let Address = Link.getAttribute("href");

        if(Address == "index.php" || Address.charAt(0) == "#")
        {
            if((CurrentSection == "" && Address == "index.php") || Address == CurrentSection)
            {
                Link.classList.add("active");
            }
            else
            {
                Link.classList.remove("active");
            }
        }
    }
}

if(document.querySelector(".topnav") != null)
{
    active_nav();
    window.addEventListener("hashchange", active_nav);
}


