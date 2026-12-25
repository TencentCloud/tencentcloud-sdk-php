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
namespace TencentCloud\Tbaas\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * InviteConsortiumMember请求参数结构体
 *
 * @method string getModule() 获取<p>模块名称</p>
 * @method void setModule(string $Module) 设置<p>模块名称</p>
 * @method string getOperation() 获取<p>操作名</p>
 * @method void setOperation(string $Operation) 设置<p>操作名</p>
 * @method string getMemberName() 获取<p>成员名称</p>
 * @method void setMemberName(string $MemberName) 设置<p>成员名称</p>
 * @method string getMemberUin() 获取<p>成员账号</p>
 * @method void setMemberUin(string $MemberUin) 设置<p>成员账号</p>
 * @method integer getConsortiumId() 获取<p>联盟ID</p>
 * @method void setConsortiumId(integer $ConsortiumId) 设置<p>联盟ID</p>
 * @method string getMemberAppId() 获取<p>邀请成员Appid</p>
 * @method void setMemberAppId(string $MemberAppId) 设置<p>邀请成员Appid</p>
 * @method string getPhoneNumber() 获取<p>成员电话</p>
 * @method void setPhoneNumber(string $PhoneNumber) 设置<p>成员电话</p>
 * @method string getEmail() 获取<p>成员邮箱</p>
 * @method void setEmail(string $Email) 设置<p>成员邮箱</p>
 * @method string getNotes() 获取<p>备注</p>
 * @method void setNotes(string $Notes) 设置<p>备注</p>
 * @method string getInviteReason() 获取<p>邀请原因</p>
 * @method void setInviteReason(string $InviteReason) 设置<p>邀请原因</p>
 */
class InviteConsortiumMemberRequest extends AbstractModel
{
    /**
     * @var string <p>模块名称</p>
     */
    public $Module;

    /**
     * @var string <p>操作名</p>
     */
    public $Operation;

    /**
     * @var string <p>成员名称</p>
     */
    public $MemberName;

    /**
     * @var string <p>成员账号</p>
     */
    public $MemberUin;

    /**
     * @var integer <p>联盟ID</p>
     */
    public $ConsortiumId;

    /**
     * @var string <p>邀请成员Appid</p>
     */
    public $MemberAppId;

    /**
     * @var string <p>成员电话</p>
     */
    public $PhoneNumber;

    /**
     * @var string <p>成员邮箱</p>
     */
    public $Email;

    /**
     * @var string <p>备注</p>
     */
    public $Notes;

    /**
     * @var string <p>邀请原因</p>
     */
    public $InviteReason;

    /**
     * @param string $Module <p>模块名称</p>
     * @param string $Operation <p>操作名</p>
     * @param string $MemberName <p>成员名称</p>
     * @param string $MemberUin <p>成员账号</p>
     * @param integer $ConsortiumId <p>联盟ID</p>
     * @param string $MemberAppId <p>邀请成员Appid</p>
     * @param string $PhoneNumber <p>成员电话</p>
     * @param string $Email <p>成员邮箱</p>
     * @param string $Notes <p>备注</p>
     * @param string $InviteReason <p>邀请原因</p>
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
        if (array_key_exists("Module",$param) and $param["Module"] !== null) {
            $this->Module = $param["Module"];
        }

        if (array_key_exists("Operation",$param) and $param["Operation"] !== null) {
            $this->Operation = $param["Operation"];
        }

        if (array_key_exists("MemberName",$param) and $param["MemberName"] !== null) {
            $this->MemberName = $param["MemberName"];
        }

        if (array_key_exists("MemberUin",$param) and $param["MemberUin"] !== null) {
            $this->MemberUin = $param["MemberUin"];
        }

        if (array_key_exists("ConsortiumId",$param) and $param["ConsortiumId"] !== null) {
            $this->ConsortiumId = $param["ConsortiumId"];
        }

        if (array_key_exists("MemberAppId",$param) and $param["MemberAppId"] !== null) {
            $this->MemberAppId = $param["MemberAppId"];
        }

        if (array_key_exists("PhoneNumber",$param) and $param["PhoneNumber"] !== null) {
            $this->PhoneNumber = $param["PhoneNumber"];
        }

        if (array_key_exists("Email",$param) and $param["Email"] !== null) {
            $this->Email = $param["Email"];
        }

        if (array_key_exists("Notes",$param) and $param["Notes"] !== null) {
            $this->Notes = $param["Notes"];
        }

        if (array_key_exists("InviteReason",$param) and $param["InviteReason"] !== null) {
            $this->InviteReason = $param["InviteReason"];
        }
    }
}
