# Agent Skills cho Frogco

Codex và Antigravity tìm skill trong `.agents/skills/` khi mở thư mục theme. Các skill được lưu cùng mã nguồn để thành viên trong nhóm dùng cùng phiên bản. Quy trình phát hành loại `.agents/` khỏi gói ZIP cài đặt WordPress.

| Nguồn | Skill |
| --- | --- |
| [WordPress/agent-skills](https://github.com/WordPress/agent-skills/tree/e6d9f2b65f9d18c991c697423268418bf73cd498) | `wp-project-triage`, `wp-block-themes`, `wp-patterns`, `wp-performance`, `wp-playground`, `blueprint` |
| [Lonsdale201/wp-agent-skills](https://github.com/Lonsdale201/wp-agent-skills/tree/7eac3b10c3b5ace12908c3616d3b3b985942d771) | `wp-i18n-audit`, `wp-utf8-text` |
| Frogco | [`wp-theme-directory-review`](skills/wp-theme-directory-review/SKILL.md), quy trình rà soát và kiểm tra gói ZIP trước khi nộp lên WordPress.org |

Từ thư mục gốc của theme, chạy `node .agents/skills/wp-project-triage/scripts/detect_wp_project.mjs` để kiểm tra cấu trúc dự án. Giấy phép của hai nguồn nằm trong `skills/`.
