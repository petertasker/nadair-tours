<?php

function renderToursAsManager($tours): void
{
    while ($tour = $tours->fetch_assoc()) {
        $id = htmlspecialchars($tour["tour_id"]);
        $name = htmlspecialchars($tour["name"]);
        $price = htmlspecialchars($tour["price"]);
        $desc = htmlspecialchars($tour["description"]);

        echo "
        <div class='tour' id='tour-$id'>
            <form method='post' action=''>
                <input type='hidden' name='tour_id' value='$id'>
                
                <h2>
                    <span class='view name'>$name</span>
                    <input class='edit name' type='text' name='name' value='$name' style='display:none;'>
                </h2>

                <p>
                    <span class='view price'>£$price</span>
                    <input class='edit price' type='number' name='price' value='$price' step='0.01' style='display:none;'>
                </p>

                <p>
                    <span class='view desc'>$desc</span>
                    <textarea class='edit desc' name='description' rows='3' cols='50' style='display:none;'>$desc</textarea>
                </p>

                <button type='button' onclick='enableEdit($id)'>Edit</button>
                <button type='submit' name='save' style='display:none;' class='save-$id'>Save</button>
                <button type='submit' name='delete_id' value='$id'>Delete</button>
            </form>
        </div>
        <hr>";
    }

    echo "
    <script>
    function enableEdit(id) 
    {
        const tour = document.getElementById('tour-' + id);
        tour.querySelectorAll('.view').forEach(el => el.style.display = 'none');
        tour.querySelectorAll('.edit').forEach(el => el.style.display = 'inline');
        tour.querySelector('.save-' + id).style.display = 'inline';
    }
    </script>
    ";
}