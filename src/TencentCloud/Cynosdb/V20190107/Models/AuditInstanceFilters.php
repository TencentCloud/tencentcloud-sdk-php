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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 查询审计实例的过滤条件
 *
 * @method string getName() 获取<p>过滤条件值。支持InstanceId-实例ID，InstanceName-实例名称，ProjectId-项目ID，TagKey-标签键，Tag-标签（以竖线分割，例：Tagkey|Tagvalue）。</p>
 * @method void setName(string $Name) 设置<p>过滤条件值。支持InstanceId-实例ID，InstanceName-实例名称，ProjectId-项目ID，TagKey-标签键，Tag-标签（以竖线分割，例：Tagkey|Tagvalue）。</p>
 * @method boolean getExactMatch() 获取<p>true表示精确查找，false表示模糊匹配。</p>
 * @method void setExactMatch(boolean $ExactMatch) 设置<p>true表示精确查找，false表示模糊匹配。</p>
 * @method array getValues() 获取<p>筛选值</p>
 * @method void setValues(array $Values) 设置<p>筛选值</p>
 */
class AuditInstanceFilters extends AbstractModel
{
    /**
     * @var string <p>过滤条件值。支持InstanceId-实例ID，InstanceName-实例名称，ProjectId-项目ID，TagKey-标签键，Tag-标签（以竖线分割，例：Tagkey|Tagvalue）。</p>
     */
    public $Name;

    /**
     * @var boolean <p>true表示精确查找，false表示模糊匹配。</p>
     */
    public $ExactMatch;

    /**
     * @var array <p>筛选值</p>
     */
    public $Values;

    /**
     * @param string $Name <p>过滤条件值。支持InstanceId-实例ID，InstanceName-实例名称，ProjectId-项目ID，TagKey-标签键，Tag-标签（以竖线分割，例：Tagkey|Tagvalue）。</p>
     * @param boolean $ExactMatch <p>true表示精确查找，false表示模糊匹配。</p>
     * @param array $Values <p>筛选值</p>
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

        if (array_key_exists("ExactMatch",$param) and $param["ExactMatch"] !== null) {
            $this->ExactMatch = $param["ExactMatch"];
        }

        if (array_key_exists("Values",$param) and $param["Values"] !== null) {
            $this->Values = $param["Values"];
        }
    }
}
