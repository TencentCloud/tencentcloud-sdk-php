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
namespace TencentCloud\Cls\V20201016\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 自定义字段键值对
 *
 * @method string getKey() 获取<p>自定义字段键</p><p>入参限制：不能以“source_”开头；不能为空字符串；长度最多为64</p>
 * @method void setKey(string $Key) 设置<p>自定义字段键</p><p>入参限制：不能以“source_”开头；不能为空字符串；长度最多为64</p>
 * @method string getValue() 获取<p>自定义字段值</p><p>入参限制：长度最多为128；不能为空字符串</p>
 * @method void setValue(string $Value) 设置<p>自定义字段值</p><p>入参限制：长度最多为128；不能为空字符串</p>
 */
class CustomField extends AbstractModel
{
    /**
     * @var string <p>自定义字段键</p><p>入参限制：不能以“source_”开头；不能为空字符串；长度最多为64</p>
     */
    public $Key;

    /**
     * @var string <p>自定义字段值</p><p>入参限制：长度最多为128；不能为空字符串</p>
     */
    public $Value;

    /**
     * @param string $Key <p>自定义字段键</p><p>入参限制：不能以“source_”开头；不能为空字符串；长度最多为64</p>
     * @param string $Value <p>自定义字段值</p><p>入参限制：长度最多为128；不能为空字符串</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}
