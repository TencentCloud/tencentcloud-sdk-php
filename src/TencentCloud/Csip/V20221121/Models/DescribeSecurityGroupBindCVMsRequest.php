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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeSecurityGroupBindCVMs请求参数结构体
 *
 * @method string getSecurityGroupID() 获取<p>安全组ID<br>参数格式：形如 sg-xxxxxxxx<br>入参限制：不能为空，且长度不超过64个字符<br>取值参考：通过资产中心的安全组资产列表获取</p>
 * @method void setSecurityGroupID(string $SecurityGroupID) 设置<p>安全组ID<br>参数格式：形如 sg-xxxxxxxx<br>入参限制：不能为空，且长度不超过64个字符<br>取值参考：通过资产中心的安全组资产列表获取</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 */
class DescribeSecurityGroupBindCVMsRequest extends AbstractModel
{
    /**
     * @var string <p>安全组ID<br>参数格式：形如 sg-xxxxxxxx<br>入参限制：不能为空，且长度不超过64个字符<br>取值参考：通过资产中心的安全组资产列表获取</p>
     */
    public $SecurityGroupID;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @param string $SecurityGroupID <p>安全组ID<br>参数格式：形如 sg-xxxxxxxx<br>入参限制：不能为空，且长度不超过64个字符<br>取值参考：通过资产中心的安全组资产列表获取</p>
     * @param array $MemberId <p>集团账号的成员id</p>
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
        if (array_key_exists("SecurityGroupID",$param) and $param["SecurityGroupID"] !== null) {
            $this->SecurityGroupID = $param["SecurityGroupID"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
