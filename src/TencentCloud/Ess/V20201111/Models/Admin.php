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
namespace TencentCloud\Ess\V20201111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 企业超管信息
 *
 * @method string getName() 获取<p>超管名</p>
 * @method void setName(string $Name) 设置<p>超管名</p>
 * @method string getMobile() 获取<p>超管手机号，打码显示<br>示例值：138****1569</p>
 * @method void setMobile(string $Mobile) 设置<p>超管手机号，打码显示<br>示例值：138****1569</p>
 * @method string getUserId() 获取<p>超管UserId</p>
 * @method void setUserId(string $UserId) 设置<p>超管UserId</p>
 */
class Admin extends AbstractModel
{
    /**
     * @var string <p>超管名</p>
     */
    public $Name;

    /**
     * @var string <p>超管手机号，打码显示<br>示例值：138****1569</p>
     */
    public $Mobile;

    /**
     * @var string <p>超管UserId</p>
     */
    public $UserId;

    /**
     * @param string $Name <p>超管名</p>
     * @param string $Mobile <p>超管手机号，打码显示<br>示例值：138****1569</p>
     * @param string $UserId <p>超管UserId</p>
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

        if (array_key_exists("Mobile",$param) and $param["Mobile"] !== null) {
            $this->Mobile = $param["Mobile"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }
    }
}
