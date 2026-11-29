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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 修改安全规范的 wrapper（区分未传与显式清空）；不传该字段=保持原值；传空数组=显式清空；传非空=覆盖更新
 *
 * @method array getSecurityTypes() 获取安全规范列表（覆盖更新；空数组 = 显式清空）；取值范围：PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA
 * @method void setSecurityTypes(array $SecurityTypes) 设置安全规范列表（覆盖更新；空数组 = 显式清空）；取值范围：PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA
 */
class UpdateSecurityTypes extends AbstractModel
{
    /**
     * @var array 安全规范列表（覆盖更新；空数组 = 显式清空）；取值范围：PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA
     */
    public $SecurityTypes;

    /**
     * @param array $SecurityTypes 安全规范列表（覆盖更新；空数组 = 显式清空）；取值范围：PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA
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
        if (array_key_exists("SecurityTypes",$param) and $param["SecurityTypes"] !== null) {
            $this->SecurityTypes = $param["SecurityTypes"];
        }
    }
}
