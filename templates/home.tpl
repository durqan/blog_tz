{include file='layouts/header.tpl'}

<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Добро пожаловать в блог!</h1>
        <p class="lead">Последние статьи по категориям</p>
    </div>
</div>

{foreach $categories as $category}
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h3 class="mb-0">{$category.name}</h3>
    </div>
    <div class="card-body">
        <p class="card-text">{$category.description}</p>
        
        <h5>Последние статьи:</h5>
        <div class="row">
            {foreach $category.recent_articles as $article}
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    {if $article.image}
                    <img src="{$article.image}" class="card-img-top article-img" alt="{$article.title}">
                    {/if}
                    <div class="card-body">
                        <h5 class="card-title">{$article.title}</h5>
                        <p class="card-text">
                            <small class="text-muted">
                                Просмотров: {$article.views} | 
                                {$article.created_at|date_format:"%d.%m.%Y"}
                            </small>
                        </p>
                        <a href="/article/{$article.id}" class="btn btn-sm btn-primary">Читать</a>
                    </div>
                </div>
            </div>
            {/foreach}
        </div>
        
        <div class="text-center mt-3">
            <a href="/category/{$category.id}" class="btn btn-outline-primary">Все статьи категории →</a>
        </div>
    </div>
</div>
{foreachelse}
<div class="alert alert-info">Статей пока нет</div>
{/foreach}

{include file='layouts/footer.tpl'}
