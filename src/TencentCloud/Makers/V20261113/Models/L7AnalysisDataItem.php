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
 * L7 或边缘函数时序数据块
 *
 * @method array getTypeValue() 获取<p>各指标时序数据列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTypeValue(array $TypeValue) 设置<p>各指标时序数据列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class L7AnalysisDataItem extends AbstractModel
{
    /**
     * @var array <p>各指标时序数据列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TypeValue;

    /**
     * @param array $TypeValue <p>各指标时序数据列表</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("TypeValue",$param) and $param["TypeValue"] !== null) {
            $this->TypeValue = [];
            foreach ($param["TypeValue"] as $key => $value){
                $obj = new MetricTypeValue();
                $obj->deserialize($value);
                array_push($this->TypeValue, $obj);
            }
        }
    }
}
