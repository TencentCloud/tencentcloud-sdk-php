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
namespace TencentCloud\Rum\V20210622\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeTDEMMetricTrend返回参数结构体
 *
 * @method string getGranularity() 获取<p>实际生效粒度</p>
 * @method void setGranularity(string $Granularity) 设置<p>实际生效粒度</p>
 * @method array getSeries() 获取<p>单查时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSeries(array $Series) 设置<p>单查时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getResults() 获取<p>批量结果，Queries 非空时返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResults(array $Results) 设置<p>批量结果，Queries 非空时返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getMaybeUncollected() 获取<p>是否可能尚未采集该子类型的指标。单项查询中已知可能未接入采集的子类型计数为 0 时返回 true，其余情况省略。</p>
 * @method void setMaybeUncollected(boolean $MaybeUncollected) 设置<p>是否可能尚未采集该子类型的指标。单项查询中已知可能未接入采集的子类型计数为 0 时返回 true，其余情况省略。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeTDEMMetricTrendResponse extends AbstractModel
{
    /**
     * @var string <p>实际生效粒度</p>
     */
    public $Granularity;

    /**
     * @var array <p>单查时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Series;

    /**
     * @var array <p>批量结果，Queries 非空时返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Results;

    /**
     * @var boolean <p>是否可能尚未采集该子类型的指标。单项查询中已知可能未接入采集的子类型计数为 0 时返回 true，其余情况省略。</p>
     */
    public $MaybeUncollected;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $Granularity <p>实际生效粒度</p>
     * @param array $Series <p>单查时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Results <p>批量结果，Queries 非空时返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $MaybeUncollected <p>是否可能尚未采集该子类型的指标。单项查询中已知可能未接入采集的子类型计数为 0 时返回 true，其余情况省略。</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("Granularity",$param) and $param["Granularity"] !== null) {
            $this->Granularity = $param["Granularity"];
        }

        if (array_key_exists("Series",$param) and $param["Series"] !== null) {
            $this->Series = [];
            foreach ($param["Series"] as $key => $value){
                $obj = new MetricTrendPoint();
                $obj->deserialize($value);
                array_push($this->Series, $obj);
            }
        }

        if (array_key_exists("Results",$param) and $param["Results"] !== null) {
            $this->Results = [];
            foreach ($param["Results"] as $key => $value){
                $obj = new MetricTrendBatchItem();
                $obj->deserialize($value);
                array_push($this->Results, $obj);
            }
        }

        if (array_key_exists("MaybeUncollected",$param) and $param["MaybeUncollected"] !== null) {
            $this->MaybeUncollected = $param["MaybeUncollected"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
