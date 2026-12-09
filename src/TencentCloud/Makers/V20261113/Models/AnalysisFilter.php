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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 分析查询过滤条件
 *
 * @method string getKey() 获取<p>过滤字段名，如 domain、host、functionName</p>
 * @method void setKey(string $Key) 设置<p>过滤字段名，如 domain、host、functionName</p>
 * @method string getOperator() 获取<p>运算符：equals、notEquals、include、notInclude、startWith、notStartWith、endWith、notEndWith</p>
 * @method void setOperator(string $Operator) 设置<p>运算符：equals、notEquals、include、notInclude、startWith、notStartWith、endWith、notEndWith</p>
 * @method array getValue() 获取<p>过滤值列表</p>
 * @method void setValue(array $Value) 设置<p>过滤值列表</p>
 */
class AnalysisFilter extends AbstractModel
{
    /**
     * @var string <p>过滤字段名，如 domain、host、functionName</p>
     */
    public $Key;

    /**
     * @var string <p>运算符：equals、notEquals、include、notInclude、startWith、notStartWith、endWith、notEndWith</p>
     */
    public $Operator;

    /**
     * @var array <p>过滤值列表</p>
     */
    public $Value;

    /**
     * @param string $Key <p>过滤字段名，如 domain、host、functionName</p>
     * @param string $Operator <p>运算符：equals、notEquals、include、notInclude、startWith、notStartWith、endWith、notEndWith</p>
     * @param array $Value <p>过滤值列表</p>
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

        if (array_key_exists("Operator",$param) and $param["Operator"] !== null) {
            $this->Operator = $param["Operator"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}
