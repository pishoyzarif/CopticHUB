<?php
require_once 'auth.php';
check_login();
require_once 'header.php';
?>

<div class="page-header dark-section py-5"
    style="background: url('images/page-header-bg.jpg') no-repeat center center / cover;">
    <div class="container py-4" style="
    z-index: 100000000;
    position: relative;
    margin-top: 100px;
">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-danger fs-6 px-3 py-2 mb-2">مساعد المنارة الذكي</span>
                <h1 class="text-white display-5 fw-bold mb-2">مساعد المنارة AI</h1>
                <p class="text-white-50 fs-5 mb-0">اسأل عن محتوى المنصة، التراث القبطي، القديسين، البطاركة، الألحان، أو
                    اطلب مساعدة في إعداد خدمتك.</p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="library.php" class="btn-default btn-highlighted me-2"><i
                        class="fa-solid fa-book-bible me-1"></i> تصفح المكتبة</a>
            </div>
        </div>
    </div>
</div>

<div class="assistant-section bg-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div
                    class="p-3 bg-warning bg-opacity-10 border border-warning rounded-4 mb-4 text-dark small d-flex align-items-center gap-3">
                    <div class="fs-2 text-warning"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <div>
                        <strong>تنويه هام من منصة المنارة:</strong> مساعد المنارة الذكي هو أداة رقمية للبحث في التراث
                        القبطي واقتراح الأفكار الخدمية، وليس كاهناً أو أب اعتراف ولا يحل محل الإرشاد الروحي الكنسي
                        الشخصي.
                    </div>
                </div>

                <div class="bg-white p-4 rounded-4 shadow-sm border mb-4">
                    <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-lightbulb text-danger me-2"></i> أسئلة
                        وموضوعات مقترحة:</h6>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <button class="btn btn-outline-danger btn-sm rounded-pill"
                            onclick="fillQuery('من هو البابا كيرلس السادس؟');">من هو البابا كيرلس السادس؟</button>
                        <button class="btn btn-outline-danger btn-sm rounded-pill"
                            onclick="fillQuery('ما هي الأجبية ومواعيد صلواتها؟');">ما هي الأجبية ومواعيد صلواتها؟</button>
                        <button class="btn btn-outline-danger btn-sm rounded-pill"
                            onclick="fillQuery('اقترح نشاطاً عن المحبة لاجتماع الثانوي والشباب');">اقترح نشاطاً عن
                            المحبة</button>
                        <button class="btn btn-outline-danger btn-sm rounded-pill"
                            onclick="fillQuery('ما هي نغمات الألحان القبطية للأعياد؟');">ألحان الأعياد
                            والمناسبات</button>
                    </div>
                </div>

                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border mb-4">
                    <div id="chatHistory" class="mb-4">
                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div class="bg-danger text-white rounded-circle p-2 fs-5 flex-shrink-0"
                                style="width:42px; height:42px; text-align:center;"><i class="fa-solid fa-robot"></i>
                            </div>
                            <div class="bg-light p-3 rounded-4 w-100 border">
                                <h6 class="fw-bold mb-1 text-danger">مساعد المنارة AI</h6>
                                <p class="mb-0 text-dark small" style="line-height: 1.8;">
                                    سلام ونعمة! كيف يمكنني مساعدتك اليوم؟ يمكنك البحث في التراث القبطي وسير الآباء، أو
                                    طلب أفكار مبتكرة لإعداد دروس ومسابقات الخدمة الكنسية.
                                </p>
                            </div>
                        </div>
                    </div>

                    <form id="aiForm" onsubmit="handleAiSubmit(event);">
                        <div class="input-group">
                            <input type="text" id="aiInput" class="form-control form-control-lg border-danger"
                                placeholder="اكتب سؤالك هنا..." required>
                            <button type="submit" id="sendBtn" class="btn-default btn-highlighted px-4 fs-6"><i
                                    class="fa-solid fa-paper-plane me-1"></i> إرسال</button>
                        </div>
                    </form>
                </div>

                <div id="sourcesCard" class="bg-white p-4 rounded-4 shadow-sm border d-none">
                    <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-book text-danger me-2"></i> المصادر
                        المعتمدة من مكتبة المنارة:</h6>
                    <ul class="list-group list-group-flush small" id="sourcesList">
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function fillQuery(text) {
        document.getElementById('aiInput').value = text;
    }

    function formatMarkdown(text) {
        if (!text) return '';
        var html = text.replace(/</g, "&lt;").replace(/>/g, "&gt;");
        
        html = html.replace(/^### (.*$)/gim, '<h6 class="fw-bold text-danger mt-3 mb-2">$1</h6>');
        html = html.replace(/^## (.*$)/gim, '<h5 class="fw-bold text-dark mt-3 mb-2">$1</h5>');
        html = html.replace(/^# (.*$)/gim, '<h4 class="fw-bold text-dark mt-3 mb-2">$1</h4>');
        
        html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        html = html.replace(/\*(.*?)\*/g, '<em>$1</em>');
        html = html.replace(/^>\s*(.*$)/gim, '<blockquote class="border-end border-danger border-3 pe-3 text-muted my-2">$1</blockquote>');
        html = html.replace(/^(---|\*\*\*)$/gim, '<hr class="my-3">');

        var lines = html.split('\n');
        var inTable = false;
        var resultLines = [];
        var tableHtml = '';

        for (var i = 0; i < lines.length; i++) {
            var line = lines[i].trim();
            if (line.startsWith('|') && line.endsWith('|')) {
                if (line.match(/^\|[\s\-:]+\|/)) {
                    continue;
                }
                var cells = line.split('|').slice(1, -1);
                if (!inTable) {
                    inTable = true;
                    tableHtml = '<div class="table-responsive my-3"><table class="table table-bordered table-striped table-sm small align-middle"><thead><tr>';
                    for (var c = 0; c < cells.length; c++) {
                        tableHtml += '<th class="bg-danger text-white fw-bold">' + cells[c].trim() + '</th>';
                    }
                    tableHtml += '</tr></thead><tbody>';
                } else {
                    tableHtml += '<tr>';
                    for (var c = 0; c < cells.length; c++) {
                        tableHtml += '<td>' + cells[c].trim() + '</td>';
                    }
                    tableHtml += '</tr>';
                }
            } else {
                if (inTable) {
                    tableHtml += '</tbody></table></div>';
                    resultLines.push(tableHtml);
                    inTable = false;
                    tableHtml = '';
                }
                resultLines.push(line);
            }
        }
        if (inTable) {
            tableHtml += '</tbody></table></div>';
            resultLines.push(tableHtml);
        }

        var formatted = resultLines.join('\n');
        // Convert bullet list items to HTML lists
        formatted = formatted.replace(/^[-•]\s+(.*)$/gm, '<ul><li>$1</li></ul>');
        formatted = formatted.replace(/\n/g, '<br>');
        return formatted;
    }

    function handleAiSubmit(e) {
        e.preventDefault();
        var input = document.getElementById('aiInput');
        var q = input.value.trim();
        if (!q) return;

        var history = document.getElementById('chatHistory');
        var sendBtn = document.getElementById('sendBtn');

        var userHtml = '<div class="d-flex align-items-start gap-3 mb-4 flex-row-reverse">' +
            '<div class="bg-secondary text-white rounded-circle p-2 fs-5 flex-shrink-0" style="width:42px; height:42px; text-align:center;"><i class="fa-solid fa-user"></i></div>' +
            '<div class="bg-danger bg-opacity-10 p-3 rounded-4 w-100 border border-danger">' +
            '<h6 class="fw-bold mb-1 text-dark">سؤالك:</h6>' +
            '<p class="mb-0 text-dark small">' + q.replace(/</g, "&lt;").replace(/>/g, "&gt;") + '</p>' +
            '</div>' +
            '</div>';

        history.innerHTML += userHtml;
        input.value = '';
        sendBtn.disabled = true;

        var formData = new FormData();
        formData.append('q', q);

        fetch('ai_backend.php', {
            method: 'POST',
            body: formData
        })
            .then(function (res) { return res.text(); })
            .then(function (text) {
                sendBtn.disabled = false;
                var data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    alert('خطأ في الاستجابة: ' + text.substring(0, 200));
                    return;
                }
                if (data.success) {
                    var parsedAnswer = formatMarkdown(data.answer);
                    var aiHtml = '<div class="d-flex align-items-start gap-3 mb-4">' +
                        '<div class="bg-danger text-white rounded-circle p-2 fs-5 flex-shrink-0" style="width:42px; height:42px; text-align:center;"><i class="fa-solid fa-robot"></i></div>' +
                        '<div class="bg-light p-3 rounded-4 w-100 border">' +
                        '<h6 class="fw-bold mb-1 text-danger">مساعد المنارة AI</h6>' +
                        '<div class="mb-0 text-dark small" style="line-height: 1.8;">' + parsedAnswer + '</div>' +
                        '</div>' +
                        '</div>';
                    history.innerHTML += aiHtml;

                    if (data.sources && data.sources.length > 0) {
                        var sourcesCard = document.getElementById('sourcesCard');
                        var sourcesList = document.getElementById('sourcesList');
                        sourcesCard.classList.remove('d-none');
                        var srcHtml = '';
                        for (var i = 0; i < data.sources.length; i++) {
                            srcHtml += '<li class="list-group-item px-0 py-1 text-muted"><i class="fa-solid fa-link text-danger me-1"></i> <a href="' + data.sources[i].url + '" class="text-danger fw-bold">' + data.sources[i].title + '</a></li>';
                        }
                        sourcesList.innerHTML = srcHtml;
                    }
                } else {
                    alert(data.message || 'حدث خطأ أثناء معالجة السؤال.');
                }
            })
            .catch(function (err) {
                sendBtn.disabled = false;
                alert('تعذر الاتصال: ' + err.message);
            });
    }
</script>

<?php require_once 'footer.php'; ?>