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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 定时任务提示词中引用的文件
 *
 * @method string getFileId() 获取<p>文件标识，与 Prompt 中占位符 [file:FileId/Name] 的 FileId 一致；仅支持 [A-Za-z0-9._-]</p>
 * @method void setFileId(string $FileId) 设置<p>文件标识，与 Prompt 中占位符 [file:FileId/Name] 的 FileId 一致；仅支持 [A-Za-z0-9._-]</p>
 * @method string getName() 获取<p>文件名，与 Prompt 中占位符 [file:FileId/Name] 的 Name 一致</p>
 * @method void setName(string $Name) 设置<p>文件名，与 Prompt 中占位符 [file:FileId/Name] 的 Name 一致</p>
 * @method string getCosUrl() 获取<p>可下载的 COS 地址（允许携带签名），仅用于一次性写入沙箱</p>
 * @method void setCosUrl(string $CosUrl) 设置<p>可下载的 COS 地址（允许携带签名），仅用于一次性写入沙箱</p>
 */
class ScheduledTaskFile extends AbstractModel
{
    /**
     * @var string <p>文件标识，与 Prompt 中占位符 [file:FileId/Name] 的 FileId 一致；仅支持 [A-Za-z0-9._-]</p>
     */
    public $FileId;

    /**
     * @var string <p>文件名，与 Prompt 中占位符 [file:FileId/Name] 的 Name 一致</p>
     */
    public $Name;

    /**
     * @var string <p>可下载的 COS 地址（允许携带签名），仅用于一次性写入沙箱</p>
     */
    public $CosUrl;

    /**
     * @param string $FileId <p>文件标识，与 Prompt 中占位符 [file:FileId/Name] 的 FileId 一致；仅支持 [A-Za-z0-9._-]</p>
     * @param string $Name <p>文件名，与 Prompt 中占位符 [file:FileId/Name] 的 Name 一致</p>
     * @param string $CosUrl <p>可下载的 COS 地址（允许携带签名），仅用于一次性写入沙箱</p>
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
        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("CosUrl",$param) and $param["CosUrl"] !== null) {
            $this->CosUrl = $param["CosUrl"];
        }
    }
}
