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
namespace TencentCloud\Essbasic\V20210526\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 员工基本信息
 *
 * @method string getName() 获取<p>指定员工姓名。</p>
 * @method void setName(string $Name) 设置<p>指定员工姓名。</p>
 * @method string getMobile() 获取<p>指定员工手机号。</p>
 * @method void setMobile(string $Mobile) 设置<p>指定员工手机号。</p>
 * @method string getIdCardNumber() 获取<p>指定员工证件号。</p><p>证件号码，应符合以下规则</p><p>中国大陆居民身份证号码应为18位字符串，由数字和大写字母X组成(如存在X，请大写)。</p>
 * @method void setIdCardNumber(string $IdCardNumber) 设置<p>指定员工证件号。</p><p>证件号码，应符合以下规则</p><p>中国大陆居民身份证号码应为18位字符串，由数字和大写字母X组成(如存在X，请大写)。</p>
 */
class StaffInfo extends AbstractModel
{
    /**
     * @var string <p>指定员工姓名。</p>
     */
    public $Name;

    /**
     * @var string <p>指定员工手机号。</p>
     */
    public $Mobile;

    /**
     * @var string <p>指定员工证件号。</p><p>证件号码，应符合以下规则</p><p>中国大陆居民身份证号码应为18位字符串，由数字和大写字母X组成(如存在X，请大写)。</p>
     */
    public $IdCardNumber;

    /**
     * @param string $Name <p>指定员工姓名。</p>
     * @param string $Mobile <p>指定员工手机号。</p>
     * @param string $IdCardNumber <p>指定员工证件号。</p><p>证件号码，应符合以下规则</p><p>中国大陆居民身份证号码应为18位字符串，由数字和大写字母X组成(如存在X，请大写)。</p>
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

        if (array_key_exists("IdCardNumber",$param) and $param["IdCardNumber"] !== null) {
            $this->IdCardNumber = $param["IdCardNumber"];
        }
    }
}
