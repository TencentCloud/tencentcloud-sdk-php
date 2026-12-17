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
 * @method string getConfirmationSentAt() 获取<p>上次确认邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setConfirmationSentAt(string $ConfirmationSentAt) 设置<p>上次确认邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getRecoverySentAt() 获取<p>上次恢复邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setRecoverySentAt(string $RecoverySentAt) 设置<p>上次恢复邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getEmailChangeSentAt() 获取<p>上次邮箱变更邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setEmailChangeSentAt(string $EmailChangeSentAt) 设置<p>上次邮箱变更邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getAppMetadata() 获取<p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
 * @method void setAppMetadata(string $AppMetadata) 设置<p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
 * @method string getUserMetadata() 获取<p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
 * @method void setUserMetadata(string $UserMetadata) 设置<p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
 * @method string getBannedUntil() 获取<p>封禁截止时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setBannedUntil(string $BannedUntil) 设置<p>封禁截止时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method boolean getIsAnonymous() 获取<p>是否匿名用户</p>
 * @method void setIsAnonymous(boolean $IsAnonymous) 设置<p>是否匿名用户</p>
 * @method boolean getIsSsoUser() 获取<p>是否SSO用户</p>
 * @method void setIsSsoUser(boolean $IsSsoUser) 设置<p>是否SSO用户</p>
 * @method string getCreatedAt() 获取<p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setCreatedAt(string $CreatedAt) 设置<p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getUpdatedAt() 获取<p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setUpdatedAt(string $UpdatedAt) 设置<p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getLastSignInAt() 获取<p>最近登录时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setLastSignInAt(string $LastSignInAt) 设置<p>最近登录时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getDeletedAt() 获取<p>软删除时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setDeletedAt(string $DeletedAt) 设置<p>软删除时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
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
     * @var string <p>上次确认邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $ConfirmationSentAt;

    /**
     * @var string <p>上次恢复邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $RecoverySentAt;

    /**
     * @var string <p>上次邮箱变更邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $EmailChangeSentAt;

    /**
     * @var string <p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
     */
    public $AppMetadata;

    /**
     * @var string <p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
     */
    public $UserMetadata;

    /**
     * @var string <p>封禁截止时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $BannedUntil;

    /**
     * @var boolean <p>是否匿名用户</p>
     */
    public $IsAnonymous;

    /**
     * @var boolean <p>是否SSO用户</p>
     */
    public $IsSsoUser;

    /**
     * @var string <p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $CreatedAt;

    /**
     * @var string <p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $UpdatedAt;

    /**
     * @var string <p>最近登录时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $LastSignInAt;

    /**
     * @var string <p>软删除时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $DeletedAt;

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
     * @param string $ConfirmationSentAt <p>上次确认邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $RecoverySentAt <p>上次恢复邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $EmailChangeSentAt <p>上次邮箱变更邮件发送时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $AppMetadata <p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
     * @param string $UserMetadata <p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
     * @param string $BannedUntil <p>封禁截止时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param boolean $IsAnonymous <p>是否匿名用户</p>
     * @param boolean $IsSsoUser <p>是否SSO用户</p>
     * @param string $CreatedAt <p>创建时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $UpdatedAt <p>更新时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $LastSignInAt <p>最近登录时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $DeletedAt <p>软删除时间(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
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

        if (array_key_exists("ConfirmationSentAt",$param) and $param["ConfirmationSentAt"] !== null) {
            $this->ConfirmationSentAt = $param["ConfirmationSentAt"];
        }

        if (array_key_exists("RecoverySentAt",$param) and $param["RecoverySentAt"] !== null) {
            $this->RecoverySentAt = $param["RecoverySentAt"];
        }

        if (array_key_exists("EmailChangeSentAt",$param) and $param["EmailChangeSentAt"] !== null) {
            $this->EmailChangeSentAt = $param["EmailChangeSentAt"];
        }

        if (array_key_exists("AppMetadata",$param) and $param["AppMetadata"] !== null) {
            $this->AppMetadata = $param["AppMetadata"];
        }

        if (array_key_exists("UserMetadata",$param) and $param["UserMetadata"] !== null) {
            $this->UserMetadata = $param["UserMetadata"];
        }

        if (array_key_exists("BannedUntil",$param) and $param["BannedUntil"] !== null) {
            $this->BannedUntil = $param["BannedUntil"];
        }

        if (array_key_exists("IsAnonymous",$param) and $param["IsAnonymous"] !== null) {
            $this->IsAnonymous = $param["IsAnonymous"];
        }

        if (array_key_exists("IsSsoUser",$param) and $param["IsSsoUser"] !== null) {
            $this->IsSsoUser = $param["IsSsoUser"];
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }

        if (array_key_exists("LastSignInAt",$param) and $param["LastSignInAt"] !== null) {
            $this->LastSignInAt = $param["LastSignInAt"];
        }

        if (array_key_exists("DeletedAt",$param) and $param["DeletedAt"] !== null) {
            $this->DeletedAt = $param["DeletedAt"];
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
