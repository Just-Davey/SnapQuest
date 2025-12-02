<div 
    x-data="postModal()"
    x-on:open-post-modal.window="openModal($event.detail.post)"
    x-cloak
>
    {{-- BACKDROP --}}
    <div 
        x-show="open"
        x-transition.opacity
        class="fixed inset-0 bg-black/70 flex items-center justify-center z-50"
        @click="closeModal()"
    ></div>

    {{-- MODAL CARD --}}
    <div 
        x-show="open"
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        @click.stop
    >
        <template x-if="post">

        <div class="bg-sqdeep rounded-xl shadow-xl overflow-hidden w-full max-w-5xl max-h-[90vh] flex">

            {{-- LEFT: IMAGE --}}
            <div class="w-1/2 bg-black flex items-center justify-center">
                <img 
                    :src="'/storage/' + post.media_path"
                    class="max-h-[90vh] w-auto object-contain cursor-pointer"
                    @dblclick="toggleLike()"
                >
            </div>

            {{-- RIGHT PANEL --}}
            <div class="w-1/2 bg-sqdark flex flex-col">

                {{-- HEADER --}}
                <div class="flex items-center gap-3 p-4 border-b border-sqdeep">
                    <img 
                        :src="'/storage/avatars/' + post.user.avatar" 
                        class="w-10 h-10 rounded-full border-2 border-sqred"
                    >

                    <div>
                        <a 
                            :href="'/profile/' + post.user.id" 
                            class="font-semibold text-sqlight hover:text-sqred"
                            x-text="post.user.username"
                        ></a>

                        <p class="text-sqlight/40 text-xs italic" 
                           x-text="'@ ' + post.topic.name"
                        ></p>
                    </div>
                </div>

                {{-- LIKE + CAPTION --}}
                <div class="p-4 border-b border-sqdeep">

                    {{-- Like Button --}}
                    <button @click="toggleLike()" class="focus:outline-none mb-2">

                        {{-- Filled heart --}}
                        <svg 
                            x-show="liked"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            class="w-7 h-7 text-sqred fill-current"
                        >
                            <path d="M11.995 21.35l-1.45-1.32C5.4 15.36 2 12.27 2 8.5 
                                     2 6.01 4.01 4 6.5 4c1.74 0 3.41.81 4.495 2.09C12.59 4.81 
                                     14.26 4 16 4 18.49 4 20.5 6.01 20.5 8.5c0 3.77-3.4 6.86-8.045 
                                     11.54l-.46.41z"/>
                        </svg>

                        {{-- Outline heart --}}
                        <svg 
                            x-show="!liked"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            class="w-7 h-7 text-sqlight"
                        >
                            <path stroke="currentColor" stroke-width="1.8"
                                  d="M12.1 20.3l-.1.1-.1-.1C7.14 15.92 4 12.98 4 9.5
                                     4 7.5 5.5 6 7.5 6c1.54 0 3.04.99 3.57 2.36h1.86C13.46 6.99 
                                     14.96 6 16.5 6 18.5 6 20 7.5 20 9.5c0 3.48-3.14 6.42-7.9 
                                     10.8z"/>
                        </svg>

                    </button>

                    {{-- Like Count --}}
                    <span 
                        class="text-sqlight cursor-pointer hover:text-sqred"
                        x-text="likesCount + ' likes'"
                        @click="$dispatch('open-likes-modal', { postId: post.id })"
                    ></span>

                    {{-- Caption --}}
                    <p class="mt-3 text-sqlight/70">
                        <span class="font-semibold text-sqlight" 
                              x-text="post.user.username"></span>
                        <span x-text="post.caption"></span>
                    </p>

                    <p class="text-sqlight/40 text-xs mt-1" x-text="post.time"></p>
                </div>

                {{-- COMMENTS --}}
                <div class="flex-1 overflow-y-auto p-4 space-y-4" id="comments-box"></div>

                {{-- COMMENT INPUT --}}
                <div class="p-4 border-t border-sqdeep">
                    <input 
                        type="text"
                        placeholder="Add a comment..."
                        class="w-full bg-sqdark text-sqlight p-2 rounded-lg outline-none"
                        @keydown.enter="addComment()"
                        x-ref="commentInput"
                    >
                </div>

            </div>

        </div>

        </template>
    </div>
</div>


{{-- JS LOGIC --}}
<script>
function postModal() {
    return {
        open: false,
        post: null,
        liked: false,
        likesCount: 0,

        openModal(postData) {
            this.post = postData;
            this.open = true;

            this.liked = postData.liked;
            this.likesCount = postData.likes_count;

            this.loadComments();
        },

        closeModal() {
            this.open = false;
            this.post = null;
        },

        toggleLike() {
            fetch(`/posts/${this.post.id}/like`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(res => res.json())
            .then(data => {
                this.liked = data.liked;
                this.likesCount = data.likes_count;
            });
        },

        loadComments() {
            fetch(`/api/post/${this.post.id}/comments`)
                .then(res => res.json())
                .then(data => {
                    let box = document.getElementById("comments-box");
                    box.innerHTML = "";

                    data.comments.forEach(comment => {
                        box.innerHTML += `
                            <div class="flex gap-3">
                                <img src="/storage/avatars/${comment.user.avatar}" class="w-8 h-8 rounded-full">
                                <div>
                                    <span class="font-semibold text-sqlight">${comment.user.username}</span>
                                    <span class="text-sqlight/70">${comment.body}</span>
                                    <p class="text-sqlight/40 text-xs">${comment.time}</p>
                                </div>
                            </div>
                        `;
                    });
                });
        },

        addComment() {
            const body = this.$refs.commentInput.value.trim();
            if (!body) return;

            fetch(`/posts/${this.post.id}/comments`, {
                method: 'POST',
                headers: { 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ body })
            })
            .then(res => res.json())
            .then(() => {
                this.$refs.commentInput.value = "";
                this.loadComments();
            });
        }
    }
}
</script>
