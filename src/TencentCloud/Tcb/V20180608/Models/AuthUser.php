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
 * 认证用户对象
 *
 * @method string getId() 获取<p>用户UUID</p>
 * @method void setId(string $Id) 设置<p>用户UUID</p>
 * @method string getAUD() 获取<p>AUD</p>
 * @method void setAUD(string $AUD) 设置<p>AUD</p>
 * @method string getRole() 获取<p>角色，默认authenticated</p>
 * @method void setRole(string $Role) 设置<p>角色，默认authenticated</p>
 * @method string getEmail() 获取<p>邮箱</p>
 * @method void setEmail(string $Email) 设置<p>邮箱</p>
 * @method string getEmailConfirmedAt() 获取<p>邮箱确认时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setEmailConfirmedAt(string $EmailConfirmedAt) 设置<p>邮箱确认时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getPhone() 获取<p>手机号</p>
 * @method void setPhone(string $Phone) 设置<p>手机号</p>
 * @method string getPhoneConfirmedAt() 获取<p>手机确认时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setPhoneConfirmedAt(string $PhoneConfirmedAt) 设置<p>手机确认时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getConfirmedAt() 获取<p>用户首次确认时间</p>
 * @method void setConfirmedAt(string $ConfirmedAt) 设置<p>用户首次确认时间</p>
 * @method string getAppMetadata() 获取<p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
 * @method void setAppMetadata(string $AppMetadata) 设置<p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
 * @method string getUserMetadata() 获取<p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
 * @method void setUserMetadata(string $UserMetadata) 设置<p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
 * @method string getCreatedAt() 获取<p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setCreatedAt(string $CreatedAt) 设置<p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getUpdatedAt() 获取<p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setUpdatedAt(string $UpdatedAt) 设置<p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method array getIdentities() 获取<p>用户的身份（登录方式）列表，一个用户可绑定多个 identity。</p>
 * @method void setIdentities(array $Identities) 设置<p>用户的身份（登录方式）列表，一个用户可绑定多个 identity。</p>
 */
class AuthUser extends AbstractModel
{
    /**
     * @var string <p>用户UUID</p>
     */
    public $Id;

    /**
     * @var string <p>AUD</p>
     */
    public $AUD;

    /**
     * @var string <p>角色，默认authenticated</p>
     */
    public $Role;

    /**
     * @var string <p>邮箱</p>
     */
    public $Email;

    /**
     * @var string <p>邮箱确认时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $EmailConfirmedAt;

    /**
     * @var string <p>手机号</p>
     */
    public $Phone;

    /**
     * @var string <p>手机确认时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $PhoneConfirmedAt;

    /**
     * @var string <p>用户首次确认时间</p>
     */
    public $ConfirmedAt;

    /**
     * @var string <p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
     */
    public $AppMetadata;

    /**
     * @var string <p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
     */
    public $UserMetadata;

    /**
     * @var string <p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $CreatedAt;

    /**
     * @var string <p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $UpdatedAt;

    /**
     * @var array <p>用户的身份（登录方式）列表，一个用户可绑定多个 identity。</p>
     */
    public $Identities;

    /**
     * @param string $Id <p>用户UUID</p>
     * @param string $AUD <p>AUD</p>
     * @param string $Role <p>角色，默认authenticated</p>
     * @param string $Email <p>邮箱</p>
     * @param string $EmailConfirmedAt <p>邮箱确认时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $Phone <p>手机号</p>
     * @param string $PhoneConfirmedAt <p>手机确认时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $ConfirmedAt <p>用户首次确认时间</p>
     * @param string $AppMetadata <p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
     * @param string $UserMetadata <p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
     * @param string $CreatedAt <p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $UpdatedAt <p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param array $Identities <p>用户的身份（登录方式）列表，一个用户可绑定多个 identity。</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("AUD",$param) and $param["AUD"] !== null) {
            $this->AUD = $param["AUD"];
        }

        if (array_key_exists("Role",$param) and $param["Role"] !== null) {
            $this->Role = $param["Role"];
        }

        if (array_key_exists("Email",$param) and $param["Email"] !== null) {
            $this->Email = $param["Email"];
        }

        if (array_key_exists("EmailConfirmedAt",$param) and $param["EmailConfirmedAt"] !== null) {
            $this->EmailConfirmedAt = $param["EmailConfirmedAt"];
        }

        if (array_key_exists("Phone",$param) and $param["Phone"] !== null) {
            $this->Phone = $param["Phone"];
        }

        if (array_key_exists("PhoneConfirmedAt",$param) and $param["PhoneConfirmedAt"] !== null) {
            $this->PhoneConfirmedAt = $param["PhoneConfirmedAt"];
        }

        if (array_key_exists("ConfirmedAt",$param) and $param["ConfirmedAt"] !== null) {
            $this->ConfirmedAt = $param["ConfirmedAt"];
        }

        if (array_key_exists("AppMetadata",$param) and $param["AppMetadata"] !== null) {
            $this->AppMetadata = $param["AppMetadata"];
        }

        if (array_key_exists("UserMetadata",$param) and $param["UserMetadata"] !== null) {
            $this->UserMetadata = $param["UserMetadata"];
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }

        if (array_key_exists("Identities",$param) and $param["Identities"] !== null) {
            $this->Identities = [];
            foreach ($param["Identities"] as $key => $value){
                $obj = new AuthIdentity();
                $obj->deserialize($value);
                array_push($this->Identities, $obj);
            }
        }
    }
}
