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
 * CreateImageCICDAccessToken请求参数结构体
 *
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method string getName() 获取<p>CI/CD名称</p>
 * @method void setName(string $Name) 设置<p>CI/CD名称</p>
 * @method integer getPeriod() 获取<p>扫描结果存储时长(30/60/90/120/150/180天)</p><p>单位：天</p>
 * @method void setPeriod(integer $Period) 设置<p>扫描结果存储时长(30/60/90/120/150/180天)</p><p>单位：天</p>
 */
class CreateImageCICDAccessTokenRequest extends AbstractModel
{
    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var string <p>CI/CD名称</p>
     */
    public $Name;

    /**
     * @var integer <p>扫描结果存储时长(30/60/90/120/150/180天)</p><p>单位：天</p>
     */
    public $Period;

    /**
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param string $Name <p>CI/CD名称</p>
     * @param integer $Period <p>扫描结果存储时长(30/60/90/120/150/180天)</p><p>单位：天</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Period",$param) and $param["Period"] !== null) {
            $this->Period = $param["Period"];
        }
    }
}
