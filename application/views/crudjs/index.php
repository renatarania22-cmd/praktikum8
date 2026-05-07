<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - CI3 REST API</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f5f5f5;
            --bg2: #ffffff;
            --card: #ffffff;
            --glass: rgba(0,0,0,0.02);
            --text: #333333;
            --text2: #555555;
            --muted: #888888;
            --accent: #667eea;
            --accent2: #764ba2;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --border: #e0e0e0;
            --radius: 10px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Inter',sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height:100vh;
        }

        /* Header */
        .app-header {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            padding:40px 0;
            text-align:center;
            box-shadow:0 4px 20px rgba(102,126,234,0.3);
        }
        .app-header h1 { font-size:2.2rem; font-weight:800; margin-bottom:6px; color: white; }
        .app-header p { opacity:0.85; font-size:0.95rem; color: white; }

        /* Nav */
        .nav-bar {
            background:var(--bg2);
            border-bottom:1px solid var(--border);
            padding:0 32px;
            display:flex;
            gap:4px;
        }
        .nav-bar a {
            color:var(--text2);
            text-decoration:none;
            padding:14px 20px;
            font-size:0.9rem;
            font-weight:500;
            border-bottom:2px solid transparent;
            transition:all 0.2s;
        }
        .nav-bar a:hover { color:var(--text); }
        .nav-bar a.active { color:var(--accent); border-bottom-color:var(--accent); }

        .container { max-width:1100px; margin:0 auto; padding:32px 20px; }

        /* Alert/Toast */
        .toast {
            position:fixed; top:20px; right:20px;
            padding:14px 24px; border-radius:10px;
            font-size:0.9rem; font-weight:500;
            z-index:9999;
            animation: slideIn 0.3s ease;
            display:none;
        }
        .toast.show { display:block; }
        .toast-success { background:rgba(34,197,94,0.15); color:var(--success); border:1px solid rgba(34,197,94,0.3); }
        .toast-error { background:rgba(239,68,68,0.15); color:var(--danger); border:1px solid rgba(239,68,68,0.3); }
        @keyframes slideIn { from{opacity:0;transform:translateX(30px)} to{opacity:1;transform:translateX(0)} }

        /* Card */
        .card {
            background:var(--card);
            backdrop-filter:blur(12px);
            border:1px solid var(--border);
            border-radius:var(--radius);
            padding:28px;
            margin-bottom:24px;
        }
        .card-header {
            display:flex; justify-content:space-between; align-items:center;
            margin-bottom:24px;
        }
        .card-header h2 { font-size:1.2rem; font-weight:700; }

        /* Buttons */
        .btn {
            display:inline-flex; align-items:center; gap:6px;
            padding:10px 20px; border-radius:8px; border:none;
            font-family:'Inter',sans-serif; font-size:0.85rem; font-weight:600;
            cursor:pointer; transition:all 0.2s; text-decoration:none;
        }
        .btn-primary { background:linear-gradient(135deg,var(--accent),var(--accent2)); color:#fff; }
        .btn-primary:hover { box-shadow:0 4px 20px rgba(102,126,234,0.4); transform:translateY(-1px); }
        .btn-success { background-color: #28a745; color: white; }
        .btn-success:hover { background-color: #218838; }
        .btn-warning { background-color: #ffc107; color: #212529; }
        .btn-warning:hover { background-color: #e0a800; }
        .btn-danger { background-color: #dc3545; color: white; }
        .btn-danger:hover { background-color: #c82333; }
        .btn-info { background-color: #17a2b8; color: white; }
        .btn-info:hover { background-color: #138496; }
        .btn-sm { padding:6px 14px; font-size:0.8rem; }

        /* Table */
        table { width:100%; border-collapse:collapse; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow:hidden; border-radius: 8px;}
        table thead { background:linear-gradient(135deg, var(--accent), var(--accent2)); color: white; }
        table th { padding:15px; text-align:left; font-weight:600; }
        table td { padding:15px; border-bottom:1px solid #e0e0e0; vertical-align:middle; color:var(--text2); }
        tbody tr:hover { background-color: #f8f9fa; }
        tbody tr:last-child td { border-bottom:none; }
        .thumb { width:60px; height:60px; object-fit:cover; border-radius:8px; border:1px solid var(--border); }
        .actions-cell { display:flex; gap:6px; flex-wrap:wrap; }
        .empty-state { text-align:center; padding:48px 20px; color:var(--muted); }
        .empty-state p { font-size:1rem; margin-bottom:16px; }

        /* Modal */
        .modal-overlay {
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,0.6); backdrop-filter:blur(4px);
            z-index:1000; justify-content:center; align-items:center;
        }
        .modal-overlay.show { display:flex; }
        .modal {
            background:var(--bg2);
            border:1px solid var(--border);
            border-radius:16px;
            width:100%; max-width:560px;
            max-height:90vh; overflow-y:auto;
            padding:32px;
            box-shadow:0 25px 60px rgba(0,0,0,0.5);
            animation:modalIn 0.25s ease;
        }
        @keyframes modalIn { from{opacity:0;transform:scale(0.95)} to{opacity:1;transform:scale(1)} }
        .modal h2 { font-size:1.2rem; font-weight:700; margin-bottom:24px; }
        .modal-actions { display:flex; gap:10px; margin-top:28px; }

        /* Form */
        .form-group { margin-bottom:18px; }
        .form-group label {
            display:block; margin-bottom:6px;
            font-size:0.85rem; font-weight:500; color:var(--text2);
        }
        .form-control {
            width:100%; padding:10px 14px;
            background:var(--bg);
            border:1px solid var(--border);
            border-radius:8px; color:var(--text);
            font-family:'Inter',sans-serif; font-size:0.9rem;
            transition:border-color 0.2s;
        }
        .form-control:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(102,126,234,0.3); }
        textarea.form-control { resize:vertical; min-height:100px; }

        /* Detail view */
        .detail-card .meta { color:var(--muted); font-size:0.85rem; margin-bottom:16px; }
        .detail-card .meta span { margin-right:20px; }
        .detail-card .detail-img { max-width:100%; border-radius:10px; margin:16px 0; border:1px solid var(--border); }
        .detail-card .article-content { line-height:1.8; color:var(--text2); white-space:pre-wrap; margin-top:16px; }

        /* Loading spinner */
        .spinner { display:inline-block; width:18px; height:18px; border:2px solid var(--border); border-top-color:var(--accent); border-radius:50%; animation:spin 0.6s linear infinite; }
        @keyframes spin { to{transform:rotate(360deg)} }
        .loading-row td { text-align:center; padding:40px; }

        /* Footer */
        footer { background:var(--bg2); border-top:1px solid var(--border); text-align:center; padding:20px; margin-top:60px; color:var(--muted); font-size:0.8rem; }
    </style>
</head>
<body>

<div class="app-header">
    <h1>📝 Posts Management</h1>
    <p>CodeIgniter 3 — CRUD with JavaScript & REST API</p>
</div>

<div class="nav-bar">
    <a href="<?php echo base_url(); ?>">Home</a>
    <a href="<?php echo base_url('posts'); ?>">Server CRUD</a>
    <a href="<?php echo base_url('crudjs'); ?>" class="active">JS CRUD (API)</a>
</div>

<!-- Toast notification -->
<div id="toast" class="toast"></div>

<div class="container">

    <!-- POST LIST -->
    <div id="list-section">
        <div class="card">
            <div class="card-header">
                <h2>📋 All Posts</h2>
                <button class="btn btn-success" onclick="showCreateModal()">+ Create New Post</button>
            </div>
            <div id="posts-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Article</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="posts-tbody">
                        <tr class="loading-row"><td colspan="6"><div class="spinner"></div> Loading posts...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- POST DETAIL (hidden by default) -->
    <div id="detail-section" style="display:none;">
        <button class="btn btn-info" onclick="showList()" style="margin-bottom:20px;">← Back to List</button>
        <div class="card detail-card" id="detail-content"></div>
    </div>

</div>

<!-- CREATE/EDIT MODAL -->
<div class="modal-overlay" id="modal-overlay">
    <div class="modal">
        <h2 id="modal-title">Create New Post</h2>
        <form id="post-form" onsubmit="handleSubmit(event)">
            <input type="hidden" id="form-id">
            <div class="form-group">
                <label>Title <span style="color:var(--danger)">*</span></label>
                <input type="text" class="form-control" id="form-title" placeholder="Enter post title" required>
            </div>
            <div class="form-group">
                <label>Author <span style="color:var(--danger)">*</span></label>
                <input type="text" class="form-control" id="form-author" placeholder="Enter author name" required>
            </div>
            <div class="form-group">
                <label>Article <span style="color:var(--danger)">*</span></label>
                <textarea class="form-control" id="form-article" placeholder="Write your article here..." required></textarea>
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" class="form-control" id="form-image" accept="image/jpeg,image/jpg,image/png">
                <small style="color:var(--muted);font-size:0.75rem;">JPG, JPEG, PNG. Max 2MB</small>
                <div id="current-image-preview" style="margin-top:8px;display:none;">
                    <img id="preview-img" style="max-width:150px;border-radius:8px;border:1px solid var(--border);">
                </div>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn btn-primary" id="submit-btn">💾 Save Post</button>
                <button type="button" class="btn btn-danger" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<footer>
    <p>CodeIgniter 3 CRUD with JavaScript &amp; REST API &copy; <?php echo date('Y'); ?></p>
</footer>

<script>
const BASE_URL = '<?php echo base_url(); ?>';
const API_URL = BASE_URL + 'api/post';

// ========== TOAST ==========
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    toast.className = 'toast show toast-' + type;
    toast.textContent = message;
    setTimeout(() => { toast.classList.remove('show'); }, 3000);
}

// ========== LIST ==========
async function loadPosts() {
    const tbody = document.getElementById('posts-tbody');
    tbody.innerHTML = '<tr class="loading-row"><td colspan="6"><div class="spinner"></div> Loading posts...</td></tr>';

    try {
        const res = await fetch(API_URL);
        const json = await res.json();

        if (json.status && json.data && json.data.length > 0) {
            let html = '';
            json.data.forEach(post => {
                const imgHtml = post.image_url
                    ? `<img src="${post.image_url}" class="thumb" alt="${escapeHtml(post.title)}">`
                    : '<span style="color:var(--muted)">No image</span>';
                const preview = escapeHtml(post.article ? post.article.substring(0, 80) : '') + (post.article && post.article.length > 80 ? '...' : '');

                html += `<tr>
                    <td>${post.id}</td>
                    <td>${imgHtml}</td>
                    <td><strong>${escapeHtml(post.title)}</strong></td>
                    <td>${escapeHtml(post.author)}</td>
                    <td style="max-width:200px;">${preview}</td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn btn-info btn-sm" onclick="viewPost(${post.id})">View</button>
                            <button class="btn btn-warning btn-sm" onclick="showEditModal(${post.id})">Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="deletePost(${post.id})">Delete</button>
                        </div>
                    </td>
                </tr>`;
            });
            tbody.innerHTML = html;
        } else {
            tbody.innerHTML = `<tr><td colspan="6">
                <div class="empty-state">
                    <p>No posts found. Create your first post!</p>
                    <button class="btn btn-success" onclick="showCreateModal()">Create Post</button>
                </div>
            </td></tr>`;
        }
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:32px;color:var(--danger);">Failed to load posts: ${err.message}</td></tr>`;
    }
}

// ========== VIEW DETAIL ==========
async function viewPost(id) {
    document.getElementById('list-section').style.display = 'none';
    document.getElementById('detail-section').style.display = 'block';
    const detail = document.getElementById('detail-content');
    detail.innerHTML = '<div style="text-align:center;padding:40px;"><div class="spinner"></div> Loading...</div>';

    try {
        const res = await fetch(API_URL + '/' + id);
        const json = await res.json();

        if (json.status && json.data) {
            const p = json.data;
            const imgHtml = p.image_url
                ? `<img src="${p.image_url}" alt="${escapeHtml(p.title)}" class="detail-img">`
                : '';
            const created = p.created_at ? new Date(p.created_at).toLocaleString('id-ID') : '';
            const updated = p.updated_at ? new Date(p.updated_at).toLocaleString('id-ID') : '';

            detail.innerHTML = `
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                    <h2 style="font-size:1.4rem;">${escapeHtml(p.title)}</h2>
                    <div class="actions-cell">
                        <button class="btn btn-warning btn-sm" onclick="showEditModal(${p.id})">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deletePost(${p.id})">Delete</button>
                    </div>
                </div>
                <div class="meta">
                    <span>👤 ${escapeHtml(p.author)}</span>
                    ${created ? '<span>📅 ' + created + '</span>' : ''}
                </div>
                ${imgHtml}
                <div class="article-content">${escapeHtml(p.article || '')}</div>
            `;
        } else {
            detail.innerHTML = '<p style="color:var(--danger);">Post not found.</p>';
        }
    } catch (err) {
        detail.innerHTML = '<p style="color:var(--danger);">Error: ' + err.message + '</p>';
    }
}

function showList() {
    document.getElementById('detail-section').style.display = 'none';
    document.getElementById('list-section').style.display = 'block';
}

// ========== CREATE MODAL ==========
function showCreateModal() {
    document.getElementById('modal-title').textContent = 'Create New Post';
    document.getElementById('submit-btn').textContent = '💾 Save Post';
    document.getElementById('form-id').value = '';
    document.getElementById('form-title').value = '';
    document.getElementById('form-author').value = '';
    document.getElementById('form-article').value = '';
    document.getElementById('form-image').value = '';
    document.getElementById('current-image-preview').style.display = 'none';
    document.getElementById('modal-overlay').classList.add('show');
}

// ========== EDIT MODAL ==========
async function showEditModal(id) {
    document.getElementById('modal-title').textContent = 'Edit Post';
    document.getElementById('submit-btn').textContent = '💾 Update Post';

    try {
        const res = await fetch(API_URL + '/' + id);
        const json = await res.json();

        if (json.status && json.data) {
            const p = json.data;
            document.getElementById('form-id').value = p.id;
            document.getElementById('form-title').value = p.title || '';
            document.getElementById('form-author').value = p.author || '';
            document.getElementById('form-article').value = p.article || '';
            document.getElementById('form-image').value = '';

            if (p.image_url) {
                document.getElementById('preview-img').src = p.image_url;
                document.getElementById('current-image-preview').style.display = 'block';
            } else {
                document.getElementById('current-image-preview').style.display = 'none';
            }

            document.getElementById('modal-overlay').classList.add('show');
        }
    } catch (err) {
        showToast('Failed to load post: ' + err.message, 'error');
    }
}

function closeModal() {
    document.getElementById('modal-overlay').classList.remove('show');
}

// ========== SUBMIT (CREATE / UPDATE) ==========
async function handleSubmit(e) {
    e.preventDefault();
    const id = document.getElementById('form-id').value;
    const isEdit = id !== '';

    const formData = new FormData();
    formData.append('title', document.getElementById('form-title').value);
    formData.append('author', document.getElementById('form-author').value);
    formData.append('article', document.getElementById('form-article').value);

    const imageFile = document.getElementById('form-image').files[0];
    if (imageFile) {
        formData.append('image', imageFile);
    }

    const submitBtn = document.getElementById('submit-btn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<div class="spinner"></div> Saving...';

    try {
        let res;
        if (isEdit) {
            // For edit, use POST with _method override since FormData doesn't work well with PUT
            formData.append('_method', 'PUT');
            res = await fetch(API_URL + '/' + id, {
                method: 'POST',
                body: formData
            });
        } else {
            res = await fetch(API_URL, {
                method: 'POST',
                body: formData
            });
        }

        const json = await res.json();

        if (json.status) {
            showToast(isEdit ? 'Post updated successfully!' : 'Post created successfully!', 'success');
            closeModal();
            loadPosts();
            showList();
        } else {
            showToast(json.message || 'Operation failed', 'error');
        }
    } catch (err) {
        showToast('Error: ' + err.message, 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = isEdit ? '💾 Update Post' : '💾 Save Post';
    }
}

// ========== DELETE ==========
async function deletePost(id) {
    if (!confirm('Are you sure you want to delete this post?')) return;

    try {
        const res = await fetch(API_URL + '/' + id, {
            method: 'DELETE'
        });
        const json = await res.json();

        if (json.status) {
            showToast('Post deleted successfully!', 'success');
            loadPosts();
            showList();
        } else {
            showToast(json.message || 'Failed to delete', 'error');
        }
    } catch (err) {
        showToast('Error: ' + err.message, 'error');
    }
}

// ========== HELPERS ==========
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text || '';
    return div.innerHTML;
}

// Close modal on overlay click
document.getElementById('modal-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});

// Load posts on page load
document.addEventListener('DOMContentLoaded', loadPosts);
</script>

</body>
</html>
