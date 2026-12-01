<?php
 $flowPlace = 0
?>

<dialog>
    <div id="donation-flow">
        <h2>Donate</h2>
        <h2>Payment</h2>
    </div>
    <form action="">
    @if($flowPlace === 0)
        {{--        radio idea--}}
        <div id="donation-type">
            <button>once</button>
            <button>monthly</button>
        </div>
        {{--        radio + regular input--}}
        <label for="donation-amount-set">a set amount</label>
        <div id="donation-amount-set">
            <button>
                <p>5,-</p>
                <p>x bottles</p>
            </button>
            <button>
                <p>10,-</p>
                <p>x bottles</p>
            </button>
            <button>
                <p>25,-</p>
                <p>x bottles</p>
            </button>
        </div>
        <label for="donation-amount-self"> a self-set amount</label>
        <input type="text" name="donation-amount" id="donation-amount-self">

{{--        impact box has the project option too--}}
        <label for="impact">impact</label>
        <div id="donation-impact">
            <p>x bottles, x gram, x m2</p>
            <p>project name, image, short description</p>
            <select name="donation-project" id="donation-project">
                <option value="project-1">project 1</option>
                <option value="project-2">project 2</option>
                <option value="project-3">project 3</option>
            </select>
        </div>
        @else
            <input type="hidden" name="donation-amount" value="5.00">
            <input type="hidden" name="donation-project" value="project-1">
        @endif
        <button type="submit">Donate X one-time</button>
    </form>
</dialog>
