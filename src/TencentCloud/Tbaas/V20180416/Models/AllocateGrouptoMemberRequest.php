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
 * AllocateGrouptoMember请求参数结构体
 *
 * @method string getModule() 获取<p>模块名</p>
 * @method void setModule(string $Module) 设置<p>模块名</p>
 * @method string getOperation() 获取<p>操作名</p>
 * @method void setOperation(string $Operation) 设置<p>操作名</p>
 * @method string getClusterId() 获取<p>网络ID</p>
 * @method void setClusterId(string $ClusterId) 设置<p>网络ID</p>
 * @method integer getGroupId() 获取<p>当前组织ID</p>
 * @method void setGroupId(integer $GroupId) 设置<p>当前组织ID</p>
 * @method string getMemberName() 获取<p>成员名称</p>
 * @method void setMemberName(string $MemberName) 设置<p>成员名称</p>
 * @method string getMemberUin() 获取<p>成员账号ID</p>
 * @method void setMemberUin(string $MemberUin) 设置<p>成员账号ID</p>
 * @method string getMemberAppid() 获取<p>成员appid</p>
 * @method void setMemberAppid(string $MemberAppid) 设置<p>成员appid</p>
 * @method integer getAllocateGroupId() 获取<p>待分配组织ID</p>
 * @method void setAllocateGroupId(integer $AllocateGroupId) 设置<p>待分配组织ID</p>
 */
class AllocateGrouptoMemberRequest extends AbstractModel
{
    /**
     * @var string <p>模块名</p>
     */
    public $Module;

    /**
     * @var string <p>操作名</p>
     */
    public $Operation;

    /**
     * @var string <p>网络ID</p>
     */
    public $ClusterId;

    /**
     * @var integer <p>当前组织ID</p>
     */
    public $GroupId;

    /**
     * @var string <p>成员名称</p>
     */
    public $MemberName;

    /**
     * @var string <p>成员账号ID</p>
     */
    public $MemberUin;

    /**
     * @var string <p>成员appid</p>
     */
    public $MemberAppid;

    /**
     * @var integer <p>待分配组织ID</p>
     */
    public $AllocateGroupId;

    /**
     * @param string $Module <p>模块名</p>
     * @param string $Operation <p>操作名</p>
     * @param string $ClusterId <p>网络ID</p>
     * @param integer $GroupId <p>当前组织ID</p>
     * @param string $MemberName <p>成员名称</p>
     * @param string $MemberUin <p>成员账号ID</p>
     * @param string $MemberAppid <p>成员appid</p>
     * @param integer $AllocateGroupId <p>待分配组织ID</p>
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

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("MemberName",$param) and $param["MemberName"] !== null) {
            $this->MemberName = $param["MemberName"];
        }

        if (array_key_exists("MemberUin",$param) and $param["MemberUin"] !== null) {
            $this->MemberUin = $param["MemberUin"];
        }

        if (array_key_exists("MemberAppid",$param) and $param["MemberAppid"] !== null) {
            $this->MemberAppid = $param["MemberAppid"];
        }

        if (array_key_exists("AllocateGroupId",$param) and $param["AllocateGroupId"] !== null) {
            $this->AllocateGroupId = $param["AllocateGroupId"];
        }
    }
}
