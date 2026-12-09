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
namespace TencentCloud\Cloudapp\V20220530\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 按量计费推量数据属性
 *
 * @method string getAttributeKey() 获取<p>属性 KEY</p>
 * @method void setAttributeKey(string $AttributeKey) 设置<p>属性 KEY</p>
 * @method string getAttributeValue() 获取<p>属性值</p>
 * @method void setAttributeValue(string $AttributeValue) 设置<p>属性值</p>
 */
class DosageAttribute extends AbstractModel
{
    /**
     * @var string <p>属性 KEY</p>
     */
    public $AttributeKey;

    /**
     * @var string <p>属性值</p>
     */
    public $AttributeValue;

    /**
     * @param string $AttributeKey <p>属性 KEY</p>
     * @param string $AttributeValue <p>属性值</p>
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
        if (array_key_exists("AttributeKey",$param) and $param["AttributeKey"] !== null) {
            $this->AttributeKey = $param["AttributeKey"];
        }

        if (array_key_exists("AttributeValue",$param) and $param["AttributeValue"] !== null) {
            $this->AttributeValue = $param["AttributeValue"];
        }
    }
}
