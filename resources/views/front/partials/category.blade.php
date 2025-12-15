<!-- CATEGORY -->
<div class="nav-3">
    <div class="nav-left">
        <ul>

            @foreach($categories as $category)
                <li>
                    <a href=""> {{$category->category_name}}</a>
                </li>
            @endforeach

        </ul>
    </div>

    <div class="nav-right">
        <a href="" style="text-decoration: underline">Bu gün - 2295 yeni elan</a>
    </div>
</div>
