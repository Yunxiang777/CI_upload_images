# CodeIgniter 圖片上傳範例

這是一個以 PHP 與 CodeIgniter 3 製作的圖片上傳示範。使用者在網頁選擇圖片後，瀏覽器以 AJAX 傳送檔案，伺服器將圖片存入 `images/`，並在頁面顯示上傳結果。專案另有一個可將圖片名稱寫入 MySQL 並列出圖片的版本。

## 快速開始

### 需求

- PHP 5.6 以上（建議使用仍受支援的 PHP 版本）
- Apache（需啟用 `mod_rewrite` 才能使用不含 `index.php` 的網址）
- MySQL 僅供資料庫版本使用

### 安裝與啟動

1. 將專案放到 Apache 網頁根目錄。此專案的 `.htaccess` 目前將網址重寫到 `/ci/`，因此預設目錄名稱應為 `ci`；若使用其他路徑，請一併修改 `.htaccess` 與 `application/config/config.php` 的 `base_url`。
2. 建立專案根目錄下的 `images/` 資料夾，並確保 PHP/Apache 執行帳號可寫入。
3. 啟動 Apache，開啟圖片上傳頁：

   ```text
   http://localhost/ci/index.php/main/image_upload
   ```

   若 rewrite 已正確設定，可使用 `http://localhost/ci/main/image_upload`。
4. 選擇 JPG、JPEG、PNG 或 GIF 圖片，按「Upload」。成功後圖片會立即顯示，不需重新整理頁面。

## 使用方式與網址

| 網址 | 用途 | 是否需要資料庫 |
| --- | --- | --- |
| `/main/image_upload` | 顯示單張 AJAX 上傳頁 | 否 |
| `/main/ajax_upload` | 接收上傳請求，回傳圖片 HTML 與檔案資訊 JSON | 否 |
| `/Images_upload/image_upload` | 顯示上傳並列出已存圖片的頁面 | 是 |
| `/Images_upload/ajax_upload` | 接收上傳、儲存圖片名稱並回傳圖片清單 HTML | 是 |

網址需加上網站基底，例如 `http://localhost/ci`。若無 rewrite，請在路徑中加入 `index.php/`。

### 資料庫圖片清單（選用）

`Images_upload` 版本會使用 `application/config/database.php` 的 MySQL 設定，並讀寫 `tbl_images`。建立資料庫（預設名稱 `codeigniter`）及資料表：

```sql
CREATE TABLE tbl_images (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL
);
```

設定好資料庫連線後，開啟 `/Images_upload/image_upload`。`main` 版本不使用資料庫，因此可先用它確認基本上傳功能。

## 專案架構

```text
.
├── index.php                    # CodeIgniter 前端控制器入口
├── .htaccess                    # Apache URL rewrite（目前固定使用 /ci/）
├── application/
│   ├── config/
│   │   ├── config.php           # base_url、index_page 等網站設定
│   │   ├── database.php         # MySQL 連線設定
│   │   └── routes.php           # 預設控制器為 Main
│   ├── controllers/
│   │   ├── main.php             # 不依賴資料庫的上傳流程
│   │   └── Images_upload.php    # 上傳並列出資料庫圖片
│   ├── models/
│   │   └── Images_model.php     # 寫入名稱、查詢圖片清單
│   └── views/
│       ├── image_upload.php     # 單張上傳頁面與 AJAX 程式
│       └── images_upload.php    # 圖片清單頁面與 AJAX 程式
└── system/                      # CodeIgniter 3 框架核心
```

### 一次上傳的處理流程

1. `main/image_upload` 載入 `image_upload.php` 畫面。
2. 使用者送出表單後，jQuery 以 `FormData` 將欄位 `image_file` POST 到 `main/ajax_upload`。
3. 控制器只允許 JPG、JPEG、PNG、GIF，並將檔案存到專案根目錄 `images/`。
4. 成功時回傳 JSON（`image` 為預覽 HTML、`data` 為 CodeIgniter 上傳檔案資訊）；失敗時回傳上傳錯誤。
5. 瀏覽器將回應放入頁面，不需整頁重新載入。

資料庫版本則由 `Images_upload` 呼叫 `Images_model`，將檔名存入 `tbl_images`，再查詢並顯示圖片清單。

## 常見調整

- **網站安裝路徑**：修改 `application/config/config.php` 的 `$config['base_url']`；若目錄不叫 `ci`，也修改 `.htaccess` 的 rewrite 目標。
- **允許的副檔名**：在控制器 `main.php` 或 `Images_upload.php` 的 `$config['allowed_types']` 調整。
- **上傳資料夾**：修改控制器的 `$config['upload_path']`，並建立對應資料夾與寫入權限。
- **頁面標題與畫面**：編輯 `application/views/image_upload.php` 或 `images_upload.php`。
- **預設首頁**：目前路由預設到 `main` 控制器；實際上傳頁需進入 `/main/image_upload`。

## 注意事項

- `images/` 不在目前檔案清單中，第一次執行前必須自行建立並授予寫入權限。
- `main/ajax_upload` 回傳 JSON；資料庫版 `Images_upload/ajax_upload` 回傳圖片清單 HTML，兩者是不同流程。
- `application/config/database.php` 預設使用本機 `root`、空密碼。部署前請改成合適的資料庫帳號密碼。
- 這是示範專案。正式上線前應另外設定檔案大小上限、強化檔案驗證，並檢查錯誤回應與存取權限。
