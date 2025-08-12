<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>All Posts</title>
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --danger: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --border-radius: 0.375rem;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: #f5f7fa;
            margin: 0;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h1 {
            color: var(--primary);
            margin-bottom: 2rem;
            font-weight: 600;
        }
        
        h2 {
            color: var(--secondary);
            margin-top: 0;
            margin-bottom: 0.5rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border-left: 4px solid #34d399;
        }
        
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #d1145a;
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }
        
        .btn-edit {
            background-color: var(--gray);
            color: white;
        }
        
        .btn-edit:hover {
            background-color: #5a6268;
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }
        
        .post-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow);
            transition: transform 0.2s ease;
        }
        
        .post-card:hover {
            transform: translateY(-2px);
        }
        
        .post-meta {
            color: var(--gray);
            font-size: 0.875rem;
            margin-top: 1rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="header-container">
        <h1>All Posts</h1>
        <a href="/posts/create" class="btn btn-primary">Create New Post</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @foreach($posts as $post)
        <article class="post-card">
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>
            <small class="post-meta">Created: {{ $post->created_at->format('F j, Y \a\t g:i a') }}</small>
            
            <div class="action-buttons">
                <a href="/posts/{{ $post->id }}/edit" class="btn btn-edit">Edit</a>
                
               <form action="/posts/{{ $post->id }}" method="POST" class="delete-form">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-danger delete-btn">
                    Delete
                </button>
            </form>

            <!-- Include SweetAlert in your head section -->
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <style>
            .delete-btn {
                background-color: #f72585;
                color: white;
                border: none;
                padding: 0.5rem 1.25rem;
                border-radius: 0.375rem;
                cursor: pointer;
                transition: all 0.2s ease;
                font-weight: 500;
            }

            .delete-btn:hover {
                background-color: #d1145a;
                transform: translateY(-1px);
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            </style>

            <script>
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function() {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#f72585',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.closest('form').submit();
                        }
                    })
                });
            });
            </script>
            </div>
        </article>
    @endforeach
</body>
</html>