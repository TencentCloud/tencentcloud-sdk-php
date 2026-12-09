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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 第三方Identity
 *
 * @method string getIdentityId() 获取<p>identity 记录自身的唯一 Id</p>
 * @method void setIdentityId(string $IdentityId) 设置<p>identity 记录自身的唯一 Id</p>
 * @method string getId() 获取<p>Identity ID</p>
 * @method void setId(string $Id) 设置<p>Identity ID</p>
 * @method string getUserId() 获取<p>用户UUID</p>
 * @method void setUserId(string $UserId) 设置<p>用户UUID</p>
 * @method string getProvider() 获取<p>提供商</p>
 * @method void setProvider(string $Provider) 设置<p>提供商</p>
 * @method string getIdentityData() 获取<p>Identity数据。因云API不支持对象类型，返回为 JSON 字符串</p>
 * @method void setIdentityData(string $IdentityData) 设置<p>Identity数据。因云API不支持对象类型，返回为 JSON 字符串</p>
 * @method string getEmail() 获取<p>邮箱</p>
 * @method void setEmail(string $Email) 设置<p>邮箱</p>
 * @method string getLastSignInAt() 获取<p>最近登录时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setLastSignInAt(string $LastSignInAt) 设置<p>最近登录时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getCreatedAt() 获取<p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setCreatedAt(string $CreatedAt) 设置<p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getUpdatedAt() 获取<p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setUpdatedAt(string $UpdatedAt) 设置<p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 */
class AuthIdentity extends AbstractModel
{
    /**
     * @var string <p>identity 记录自身的唯一 Id</p>
     */
    public $IdentityId;

    /**
     * @var string <p>Identity ID</p>
     */
    public $Id;

    /**
     * @var string <p>用户UUID</p>
     */
    public $UserId;

    /**
     * @var string <p>提供商</p>
     */
    public $Provider;

    /**
     * @var string <p>Identity数据。因云API不支持对象类型，返回为 JSON 字符串</p>
     */
    public $IdentityData;

    /**
     * @var string <p>邮箱</p>
     */
    public $Email;

    /**
     * @var string <p>最近登录时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $LastSignInAt;

    /**
     * @var string <p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $CreatedAt;

    /**
     * @var string <p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $UpdatedAt;

    /**
     * @param string $IdentityId <p>identity 记录自身的唯一 Id</p>
     * @param string $Id <p>Identity ID</p>
     * @param string $UserId <p>用户UUID</p>
     * @param string $Provider <p>提供商</p>
     * @param string $IdentityData <p>Identity数据。因云API不支持对象类型，返回为 JSON 字符串</p>
     * @param string $Email <p>邮箱</p>
     * @param string $LastSignInAt <p>最近登录时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $CreatedAt <p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $UpdatedAt <p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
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
        if (array_key_exists("IdentityId",$param) and $param["IdentityId"] !== null) {
            $this->IdentityId = $param["IdentityId"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("IdentityData",$param) and $param["IdentityData"] !== null) {
            $this->IdentityData = $param["IdentityData"];
        }

        if (array_key_exists("Email",$param) and $param["Email"] !== null) {
            $this->Email = $param["Email"];
        }

        if (array_key_exists("LastSignInAt",$param) and $param["LastSignInAt"] !== null) {
            $this->LastSignInAt = $param["LastSignInAt"];
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }
    }
}
