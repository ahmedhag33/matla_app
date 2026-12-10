<div class="modal fade" id="details-news">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header-matla">
                <h4 class="modal-title">
                    <i class="fas fa-newspaper"></i>
                    {{ __('News Details') }}
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="card-body p-0">
                    @if ($data)
                        <main class="news-page">
                            <div class="news-layout">

                                <aside class="news-sidebar">
                                    <section class="panel">
                                        <div class="panel-heading">
                                            <span>بيانات الخبر</span>
                                            <span class="heading-icon" aria-hidden="true">ⓘ</span>
                                        </div>
                                        <div class="panel-body">
                                            <div class="info-row">
                                                <span class="info-label"><span class="line-icon">✓</span> الحالة</span>
                                                {!! $data->status_to_string !!}
                                            </div>
                                            <div class="info-row">
                                                <span class="info-label"><span class="line-icon">▦</span> تاريخ
                                                    النشر</span>
                                                <span>{{ $data->created_at_formatted }}</span>
                                            </div>
                                            <div class="info-row">
                                                <span class="info-label"><span class="line-icon">♙</span> الكاتب</span>
                                                <span> {{ $data->author->name }}</span>
                                            </div>
                                        </div>
                                    </section>

                                    <section class="panel">
                                        <div class="panel-heading">
                                            <span>المصادر </span>
                                            <span class="heading-icon" aria-hidden="true">↗</span>
                                        </div>
                                        <div class="panel-body sources-list">
                                           @foreach ($data->sources as $source)
                                             <a class="source-row" href="{{ $source->url }}" target="_blank" rel="noopener">
                                                 <span class="source-name"><span class="line-icon">◎</span>
                                                     {{ $source->title }}</span>
                                                 <span class="external-icon">↗</span>
                                             </a>
                                           @endforeach
                                        </div>
                                    </section>

                                    <section class="panel">
                                        <div class="panel-heading">
                                            <span>المرفقات </span>
                                            <span class="heading-icon" aria-hidden="true">▧</span>
                                        </div>
                                        <div class="attachments">
                                            @foreach ($data->image_attachment_to_url as $item)
                                                <figure class="attachment">
                                                    <img src="{{ $item }}" alt="صورة مرفق">
                                                    <figcaption>{{ $data->title }}</figcaption>
                                                </figure>
                                            @endforeach
                                        </div>
                                    </section>
                                </aside>

                                <article class="news-content">
                                    <h1 class="news-title">
                                        {{ $data->title }}
                                    </h1>

                                    <figure class="cover-image">
                                        <img src="{{ $data->image_path_to_url }}" alt="صورة رئيسية للخبر">
                                    </figure>

                                    <section class="summary-box">
                                        <h2 class="section-title">ملخص الخبر</h2>
                                        <p>
                                            {{ $data->summary }}
                                        </p>
                                    </section>

                                    <section class="article-section">
                                        <h2 class="section-title">نص الخبر</h2>
                                        <div class="article-text">
                                            {!! $data->content !!}
                                        </div>
                                    </section>
                                </article>
                            </div>

                            <footer class="news-actions">
                                <button class="btn btn-light" type="button">إغلاق <span
                                        aria-hidden="true">×</span></button>
                                <div class="action-group">
                                    <button class="btn btn-outline" type="button"><span aria-hidden="true">▣</span>
                                        طباعة</button>
                                    <button class="btn btn-primary" type="button"><span aria-hidden="true">✎</span>
                                        تعديل
                                        الخبر</button>
                                </div>
                            </footer>
                        </main>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
