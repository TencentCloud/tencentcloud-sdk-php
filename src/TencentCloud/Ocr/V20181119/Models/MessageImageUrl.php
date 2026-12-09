<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 图片引用
 *
 * @method string getUrl() 获取<p>图片 URL 或 Base64 Data URI。</p><p>- HTTP(S) URL：如 https://host/path/image.jpg，不允许内网地址；</p><p>- Base64 Data URI：如 data:image/png;base64,iVBORw0KGgo...；</p><p>- 支持格式：PNG、JPG、JPEG、BMP、WEBP、TIFF；</p><p>- 文件大小：≤ 10 MB；</p><p>- 单边分辨率：20 ~ 10000 px；</p><p>- 单次请求图片数：≤ 1 张。</p>
 * @method void setUrl(string $Url) 设置<p>图片 URL 或 Base64 Data URI。</p><p>- HTTP(S) URL：如 https://host/path/image.jpg，不允许内网地址；</p><p>- Base64 Data URI：如 data:image/png;base64,iVBORw0KGgo...；</p><p>- 支持格式：PNG、JPG、JPEG、BMP、WEBP、TIFF；</p><p>- 文件大小：≤ 10 MB；</p><p>- 单边分辨率：20 ~ 10000 px；</p><p>- 单次请求图片数：≤ 1 张。</p>
 */
class MessageImageUrl extends AbstractModel
{
    /**
     * @var string <p>图片 URL 或 Base64 Data URI。</p><p>- HTTP(S) URL：如 https://host/path/image.jpg，不允许内网地址；</p><p>- Base64 Data URI：如 data:image/png;base64,iVBORw0KGgo...；</p><p>- 支持格式：PNG、JPG、JPEG、BMP、WEBP、TIFF；</p><p>- 文件大小：≤ 10 MB；</p><p>- 单边分辨率：20 ~ 10000 px；</p><p>- 单次请求图片数：≤ 1 张。</p>
     */
    public $Url;

    /**
     * @param string $Url <p>图片 URL 或 Base64 Data URI。</p><p>- HTTP(S) URL：如 https://host/path/image.jpg，不允许内网地址；</p><p>- Base64 Data URI：如 data:image/png;base64,iVBORw0KGgo...；</p><p>- 支持格式：PNG、JPG、JPEG、BMP、WEBP、TIFF；</p><p>- 文件大小：≤ 10 MB；</p><p>- 单边分辨率：20 ~ 10000 px；</p><p>- 单次请求图片数：≤ 1 张。</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }
    }
}
