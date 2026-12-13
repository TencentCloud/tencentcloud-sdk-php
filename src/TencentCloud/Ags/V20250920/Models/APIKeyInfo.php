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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * API密钥简略信息
 *
 * @method string getName() 获取<p>API密钥名称</p>
 * @method void setName(string $Name) 设置<p>API密钥名称</p>
 * @method string getKeyId() 获取<p>API密钥ID</p>
 * @method void setKeyId(string $KeyId) 设置<p>API密钥ID</p>
 * @method string getStatus() 获取<p>密钥状态。可以为API_KEY_STATUS_ACTIVE，或API_KEY_STATUS_INACTIVE</p>
 * @method void setStatus(string $Status) 设置<p>密钥状态。可以为API_KEY_STATUS_ACTIVE，或API_KEY_STATUS_INACTIVE</p>
 * @method string getMaskedKey() 获取<p>隐藏部分字符的API密钥，方便用户辨认</p>
 * @method void setMaskedKey(string $MaskedKey) 设置<p>隐藏部分字符的API密钥，方便用户辨认</p>
 * @method string getCreatedAt() 获取<p>API密钥创建时间</p>
 * @method void setCreatedAt(string $CreatedAt) 设置<p>API密钥创建时间</p>
 * @method string getLastUsedAt() 获取<p>API密钥最后使用时间</p><p>参数格式：遵循RFC3339规范的UTC时间格式，例如2025-09-12T09:05:00Z</p><p>密钥从未使用过时不返回该字段；使用时间异步聚合更新，存在分钟级延迟。</p>
 * @method void setLastUsedAt(string $LastUsedAt) 设置<p>API密钥最后使用时间</p><p>参数格式：遵循RFC3339规范的UTC时间格式，例如2025-09-12T09:05:00Z</p><p>密钥从未使用过时不返回该字段；使用时间异步聚合更新，存在分钟级延迟。</p>
 */
class APIKeyInfo extends AbstractModel
{
    /**
     * @var string <p>API密钥名称</p>
     */
    public $Name;

    /**
     * @var string <p>API密钥ID</p>
     */
    public $KeyId;

    /**
     * @var string <p>密钥状态。可以为API_KEY_STATUS_ACTIVE，或API_KEY_STATUS_INACTIVE</p>
     */
    public $Status;

    /**
     * @var string <p>隐藏部分字符的API密钥，方便用户辨认</p>
     */
    public $MaskedKey;

    /**
     * @var string <p>API密钥创建时间</p>
     */
    public $CreatedAt;

    /**
     * @var string <p>API密钥最后使用时间</p><p>参数格式：遵循RFC3339规范的UTC时间格式，例如2025-09-12T09:05:00Z</p><p>密钥从未使用过时不返回该字段；使用时间异步聚合更新，存在分钟级延迟。</p>
     */
    public $LastUsedAt;

    /**
     * @param string $Name <p>API密钥名称</p>
     * @param string $KeyId <p>API密钥ID</p>
     * @param string $Status <p>密钥状态。可以为API_KEY_STATUS_ACTIVE，或API_KEY_STATUS_INACTIVE</p>
     * @param string $MaskedKey <p>隐藏部分字符的API密钥，方便用户辨认</p>
     * @param string $CreatedAt <p>API密钥创建时间</p>
     * @param string $LastUsedAt <p>API密钥最后使用时间</p><p>参数格式：遵循RFC3339规范的UTC时间格式，例如2025-09-12T09:05:00Z</p><p>密钥从未使用过时不返回该字段；使用时间异步聚合更新，存在分钟级延迟。</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("KeyId",$param) and $param["KeyId"] !== null) {
            $this->KeyId = $param["KeyId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("MaskedKey",$param) and $param["MaskedKey"] !== null) {
            $this->MaskedKey = $param["MaskedKey"];
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("LastUsedAt",$param) and $param["LastUsedAt"] !== null) {
            $this->LastUsedAt = $param["LastUsedAt"];
        }
    }
}
