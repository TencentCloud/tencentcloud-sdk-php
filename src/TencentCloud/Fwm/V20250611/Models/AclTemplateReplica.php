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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 共享地址模板副本
 *
 * @method MemberInfo getMember() 获取<p>成员信息</p>
 * @method void setMember(MemberInfo $Member) 设置<p>成员信息</p>
 * @method string getCfwUuid() 获取<p>模板副本CFW侧uuid</p>
 * @method void setCfwUuid(string $CfwUuid) 设置<p>模板副本CFW侧uuid</p>
 * @method string getCfwTmplId() 获取<p>模板副本CFW侧tmplId</p>
 * @method void setCfwTmplId(string $CfwTmplId) 设置<p>模板副本CFW侧tmplId</p>
 */
class AclTemplateReplica extends AbstractModel
{
    /**
     * @var MemberInfo <p>成员信息</p>
     */
    public $Member;

    /**
     * @var string <p>模板副本CFW侧uuid</p>
     */
    public $CfwUuid;

    /**
     * @var string <p>模板副本CFW侧tmplId</p>
     */
    public $CfwTmplId;

    /**
     * @param MemberInfo $Member <p>成员信息</p>
     * @param string $CfwUuid <p>模板副本CFW侧uuid</p>
     * @param string $CfwTmplId <p>模板副本CFW侧tmplId</p>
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
        if (array_key_exists("Member",$param) and $param["Member"] !== null) {
            $this->Member = new MemberInfo();
            $this->Member->deserialize($param["Member"]);
        }

        if (array_key_exists("CfwUuid",$param) and $param["CfwUuid"] !== null) {
            $this->CfwUuid = $param["CfwUuid"];
        }

        if (array_key_exists("CfwTmplId",$param) and $param["CfwTmplId"] !== null) {
            $this->CfwTmplId = $param["CfwTmplId"];
        }
    }
}
