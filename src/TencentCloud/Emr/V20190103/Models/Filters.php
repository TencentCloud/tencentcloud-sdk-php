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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Emr集群列表实例自定义查询过滤
 *
 * @method string getName() 获取<p>字段名称</p>
 * @method void setName(string $Name) 设置<p>字段名称</p>
 * @method array getValues() 获取<p>过滤字段值</p>
 * @method void setValues(array $Values) 设置<p>过滤字段值</p>
 */
class Filters extends AbstractModel
{
    /**
     * @var string <p>字段名称</p>
     */
    public $Name;

    /**
     * @var array <p>过滤字段值</p>
     */
    public $Values;

    /**
     * @param string $Name <p>字段名称</p>
     * @param array $Values <p>过滤字段值</p>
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

        if (array_key_exists("Values",$param) and $param["Values"] !== null) {
            $this->Values = $param["Values"];
        }
    }
}
