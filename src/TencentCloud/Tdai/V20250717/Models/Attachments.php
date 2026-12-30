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
namespace TencentCloud\Tdai\V20250717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 聊天图片附件列表
 *
 * @method string getCosKey() 获取<p>cos key</p>
 * @method void setCosKey(string $CosKey) 设置<p>cos key</p>
 * @method string getMimeType() 获取<p>图片类型</p>
 * @method void setMimeType(string $MimeType) 设置<p>图片类型</p>
 * @method string getFileName() 获取<p>原始文件名</p>
 * @method void setFileName(string $FileName) 设置<p>原始文件名</p>
 */
class Attachments extends AbstractModel
{
    /**
     * @var string <p>cos key</p>
     */
    public $CosKey;

    /**
     * @var string <p>图片类型</p>
     */
    public $MimeType;

    /**
     * @var string <p>原始文件名</p>
     */
    public $FileName;

    /**
     * @param string $CosKey <p>cos key</p>
     * @param string $MimeType <p>图片类型</p>
     * @param string $FileName <p>原始文件名</p>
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
        if (array_key_exists("CosKey",$param) and $param["CosKey"] !== null) {
            $this->CosKey = $param["CosKey"];
        }

        if (array_key_exists("MimeType",$param) and $param["MimeType"] !== null) {
            $this->MimeType = $param["MimeType"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }
    }
}
