export type Creator = {
    id: number;
    name: string;
    username: string;
    avatar_url?: string | null;
    bio?: string | null;
    role?: string;
    published_comics_count?: number;
    followers_count?: number;
};

export type Category = {
    id: number;
    name: string;
    slug: string;
    color?: string;
    comics_count?: number;
};

export type Genre = {
    id: number;
    name: string;
    slug: string;
    comics_count?: number;
};

export type Chapter = {
    id: number;
    comic_id?: number;
    title: string;
    number: number;
    is_published?: boolean;
    published_at?: string | null;
    pages_count?: number;
    pages?: ComicPage[];
};

export type ComicPage = {
    id: number;
    image_url: string;
    page_number: number;
};

export type Comic = {
    id: number;
    user_id?: number;
    category_id?: number | null;
    title: string;
    slug: string;
    synopsis: string;
    cover_url?: string | null;
    status: 'ongoing' | 'completed' | 'hiatus';
    is_published: boolean;
    published_at?: string | null;
    views_count: number;
    likes_count: number;
    bookmarks_count: number;
    comments_count: number;
    chapters_count?: number;
    is_bookmarked?: boolean;
    category?: Category | null;
    genres?: Genre[];
    creator?: Creator;
    chapters?: Chapter[];
    latest_chapter?: Chapter | null;
};

export type Comment = {
    id: number;
    body: string;
    created_at: string;
    user: Creator;
    replies?: Comment[];
};

export type PostComment = Comment & {
    replies?: PostComment[];
};

export type ReadingHistory = {
    id: number;
    comic_id: number;
    chapter_id: number | null;
    last_page: number;
    updated_at: string;
    comic?: Comic;
    chapter?: Chapter | null;
};

export type Bookmark = {
    id: number;
    comic: Comic;
    created_at: string;
};

export type CommunityPost = {
    id: number;
    body: string | null;
    image_url?: string | null;
    created_at: string;
    likes_count: number;
    comments_count: number;
    is_liked?: boolean;
    user: Creator;
    comic?: Pick<Comic, 'id' | 'title' | 'slug' | 'cover_url'> | null;
    comments?: PostComment[];
};

export type Paginator<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    links: { url: string | null; label: string; active: boolean }[];
};

export type AppNotification = {
    id: string;
    read_at: string | null;
    created_at: string;
    data: {
        type: string;
        message: string;
        url: string;
        actor?: { name: string; username: string; avatar_url?: string | null };
    };
};
