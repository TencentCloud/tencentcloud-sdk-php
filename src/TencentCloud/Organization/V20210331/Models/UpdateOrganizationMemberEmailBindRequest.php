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
namespace TencentCloud\Organization\V20210331\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpdateOrganizationMemberEmailBind请求参数结构体
 *
 * @method integer getMemberUin() 获取<p>成员Uin。</p>
 * @method void setMemberUin(integer $MemberUin) 设置<p>成员Uin。</p>
 * @method integer getBindId() 获取<p>绑定ID。可以通过<a href="https://cloud.tencent.com/document/product/850/93332">DescribeOrganizationMemberEmailBind</a>获取</p>
 * @method void setBindId(integer $BindId) 设置<p>绑定ID。可以通过<a href="https://cloud.tencent.com/document/product/850/93332">DescribeOrganizationMemberEmailBind</a>获取</p>
 * @method string getEmail() 获取<p>邮箱地址。</p>
 * @method void setEmail(string $Email) 设置<p>邮箱地址。</p>
 * @method string getCountryCode() 获取<p>国际区号。</p>
 * @method void setCountryCode(string $CountryCode) 设置<p>国际区号。</p>
 * @method string getPhone() 获取<p>手机号。</p>
 * @method void setPhone(string $Phone) 设置<p>手机号。</p>
 * @method boolean getIsSyncReceiver() 获取<p>是否同步联系手机</p><p>枚举值：</p><ul><li>true： 同步</li><li>false： 不同步</li></ul>
 * @method void setIsSyncReceiver(boolean $IsSyncReceiver) 设置<p>是否同步联系手机</p><p>枚举值：</p><ul><li>true： 同步</li><li>false： 不同步</li></ul>
 */
class UpdateOrganizationMemberEmailBindRequest extends AbstractModel
{
    /**
     * @var integer <p>成员Uin。</p>
     */
    public $MemberUin;

    /**
     * @var integer <p>绑定ID。可以通过<a href="https://cloud.tencent.com/document/product/850/93332">DescribeOrganizationMemberEmailBind</a>获取</p>
     */
    public $BindId;

    /**
     * @var string <p>邮箱地址。</p>
     */
    public $Email;

    /**
     * @var string <p>国际区号。</p>
     */
    public $CountryCode;

    /**
     * @var string <p>手机号。</p>
     */
    public $Phone;

    /**
     * @var boolean <p>是否同步联系手机</p><p>枚举值：</p><ul><li>true： 同步</li><li>false： 不同步</li></ul>
     */
    public $IsSyncReceiver;

    /**
     * @param integer $MemberUin <p>成员Uin。</p>
     * @param integer $BindId <p>绑定ID。可以通过<a href="https://cloud.tencent.com/document/product/850/93332">DescribeOrganizationMemberEmailBind</a>获取</p>
     * @param string $Email <p>邮箱地址。</p>
     * @param string $CountryCode <p>国际区号。</p>
     * @param string $Phone <p>手机号。</p>
     * @param boolean $IsSyncReceiver <p>是否同步联系手机</p><p>枚举值：</p><ul><li>true： 同步</li><li>false： 不同步</li></ul>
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
        if (array_key_exists("MemberUin",$param) and $param["MemberUin"] !== null) {
            $this->MemberUin = $param["MemberUin"];
        }

        if (array_key_exists("BindId",$param) and $param["BindId"] !== null) {
            $this->BindId = $param["BindId"];
        }

        if (array_key_exists("Email",$param) and $param["Email"] !== null) {
            $this->Email = $param["Email"];
        }

        if (array_key_exists("CountryCode",$param) and $param["CountryCode"] !== null) {
            $this->CountryCode = $param["CountryCode"];
        }

        if (array_key_exists("Phone",$param) and $param["Phone"] !== null) {
            $this->Phone = $param["Phone"];
        }

        if (array_key_exists("IsSyncReceiver",$param) and $param["IsSyncReceiver"] !== null) {
            $this->IsSyncReceiver = $param["IsSyncReceiver"];
        }
    }
}
