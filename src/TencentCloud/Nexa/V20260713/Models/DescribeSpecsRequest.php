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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeSpecs请求参数结构体
 *
 * @method string getEngine() 获取<p>引擎类型，区分大小写。取值：Nexa-数据库引擎、Analysis-分析引擎、Search-搜索引擎、WideTable-宽表引擎、NTS-传输服务。不传或传空字符串时按 Nexa 处理</p>
 * @method void setEngine(string $Engine) 设置<p>引擎类型，区分大小写。取值：Nexa-数据库引擎、Analysis-分析引擎、Search-搜索引擎、WideTable-宽表引擎、NTS-传输服务。不传或传空字符串时按 Nexa 处理</p>
 */
class DescribeSpecsRequest extends AbstractModel
{
    /**
     * @var string <p>引擎类型，区分大小写。取值：Nexa-数据库引擎、Analysis-分析引擎、Search-搜索引擎、WideTable-宽表引擎、NTS-传输服务。不传或传空字符串时按 Nexa 处理</p>
     */
    public $Engine;

    /**
     * @param string $Engine <p>引擎类型，区分大小写。取值：Nexa-数据库引擎、Analysis-分析引擎、Search-搜索引擎、WideTable-宽表引擎、NTS-传输服务。不传或传空字符串时按 Nexa 处理</p>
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
        if (array_key_exists("Engine",$param) and $param["Engine"] !== null) {
            $this->Engine = $param["Engine"];
        }
    }
}
