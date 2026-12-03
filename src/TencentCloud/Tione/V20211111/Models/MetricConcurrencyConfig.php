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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 多并发模式，在模型下，选指标的哪个并发作为最终结果
 *
 * @method string getName() 获取指标名
 * @method void setName(string $Name) 设置指标名
 * @method integer getConcurrency() 获取选定的并发数
 * @method void setConcurrency(integer $Concurrency) 设置选定的并发数
 */
class MetricConcurrencyConfig extends AbstractModel
{
    /**
     * @var string 指标名
     */
    public $Name;

    /**
     * @var integer 选定的并发数
     */
    public $Concurrency;

    /**
     * @param string $Name 指标名
     * @param integer $Concurrency 选定的并发数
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

        if (array_key_exists("Concurrency",$param) and $param["Concurrency"] !== null) {
            $this->Concurrency = $param["Concurrency"];
        }
    }
}
