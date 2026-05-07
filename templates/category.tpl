{include file='layouts/header.tpl'}

<div class="category-header">
    <h1>{$category.name}</h1>
    <p class="lead">{$category.description}</p>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <strong>Всего статей: {$articles|count}</strong>
    </div>
    <div class="col-md-6 text-end">
        <form method="GET" class="d-inline">
            <label for="sort" class="me-2">Сортировать:</label>
            <select name="sort" id="sort" class="form-select sort-select" onchange="this.form.submit()">
                {foreach $sorts as $key => $label}
                <option value="{$key}" {if $currentSort == $key}selected{/if}>{$label}</option>
                {/foreach}
            </select>
        </form>
    </div>
</div>

<div class="row">
    {foreach $articles as $article}
    <div class="col-md-12 mb-3">
        <div class="card article-card">
            <div class="row g-0">
                {if $article.image}
                <div class="col-md-3">
                    <img src="{$article.image}" class="img-fluid rounded-start" style="height: 150px; object-fit: cover; width: 100%;" alt="{$article.title}">
                </div>
                <div class="col-md-9">
                {else}
                <div class="col-md-12">
                {/if}
                    <div class="card-body">
                        <h5 class="card-title">{$article.title}</h5>
                        <p class="card-text">{$article.description}</p>
                        <p class="card-text">
                            <small class="text-muted">
                                Просмотров: {$article.views} | 
                                {$article.created_at|date_format:"%d.%m.%Y %H:%M"}
                            </small>
                        </p>
                        <a href="/article/{$article.id}" class="btn btn-primary">Читать далее →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {foreachelse}
    <div class="col-12">
        <div class="alert alert-info">В этой категории пока нет статей</div>
    </div>
    {/foreach}
</div>

{if $totalPages > 1}
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center">
        {if $currentPage > 1}
        <li class="page-item">
            <a class="page-link" href="?page={$currentPage-1}&sort={$currentSort}">← Предыдущая</a>
        </li>
        {/if}
        
        {for $page=1 to $totalPages}
        <li class="page-item {if $page == $currentPage}active{/if}">
            <a class="page-link" href="?page={$page}&sort={$currentSort}">{$page}</a>
        </li>
        {/for}
        
        {if $currentPage < $totalPages}
        <li class="page-item">
            <a class="page-link" href="?page={$currentPage+1}&sort={$currentSort}">Следующая →</a>
        </li>
        {/if}
    </ul>
</nav>
{/if}

{include file='layouts/footer.tpl'}
