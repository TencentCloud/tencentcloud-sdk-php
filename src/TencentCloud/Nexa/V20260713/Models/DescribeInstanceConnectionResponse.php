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
 * DescribeInstanceConnection返回参数结构体
 *
 * @method array getNexa() 获取<p>Nexa 引擎连接端点。Nexa 引擎按固定顺序返回 4 个连接端点。默认连接端点随实例创建开通；其余端点默认未开启，状态（Status）为 closed，连接地址（Address）为空。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNexa(array $Nexa) 设置<p>Nexa 引擎连接端点。Nexa 引擎按固定顺序返回 4 个连接端点。默认连接端点随实例创建开通；其余端点默认未开启，状态（Status）为 closed，连接地址（Address）为空。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSearch() 获取<p>Search 引擎连接端点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSearch(array $Search) 设置<p>Search 引擎连接端点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getAnalysis() 获取<p>Analysis 引擎连接端点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAnalysis(array $Analysis) 设置<p>Analysis 引擎连接端点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getWideTable() 获取<p>宽表引擎 连接端点。宽表引擎未启用或尚未建成时，返回空数组。连接开通中会返回一个端点，但连接地址（Address）为空；连接开通后，该端点会提供用于读写宽表数据的连接地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setWideTable(array $WideTable) 设置<p>宽表引擎 连接端点。宽表引擎未启用或尚未建成时，返回空数组。连接开通中会返回一个端点，但连接地址（Address）为空；连接开通后，该端点会提供用于读写宽表数据的连接地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeInstanceConnectionResponse extends AbstractModel
{
    /**
     * @var array <p>Nexa 引擎连接端点。Nexa 引擎按固定顺序返回 4 个连接端点。默认连接端点随实例创建开通；其余端点默认未开启，状态（Status）为 closed，连接地址（Address）为空。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Nexa;

    /**
     * @var array <p>Search 引擎连接端点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Search;

    /**
     * @var array <p>Analysis 引擎连接端点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Analysis;

    /**
     * @var array <p>宽表引擎 连接端点。宽表引擎未启用或尚未建成时，返回空数组。连接开通中会返回一个端点，但连接地址（Address）为空；连接开通后，该端点会提供用于读写宽表数据的连接地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $WideTable;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $Nexa <p>Nexa 引擎连接端点。Nexa 引擎按固定顺序返回 4 个连接端点。默认连接端点随实例创建开通；其余端点默认未开启，状态（Status）为 closed，连接地址（Address）为空。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Search <p>Search 引擎连接端点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Analysis <p>Analysis 引擎连接端点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $WideTable <p>宽表引擎 连接端点。宽表引擎未启用或尚未建成时，返回空数组。连接开通中会返回一个端点，但连接地址（Address）为空；连接开通后，该端点会提供用于读写宽表数据的连接地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Nexa",$param) and $param["Nexa"] !== null) {
            $this->Nexa = [];
            foreach ($param["Nexa"] as $key => $value){
                $obj = new ConnectionEndpoint();
                $obj->deserialize($value);
                array_push($this->Nexa, $obj);
            }
        }

        if (array_key_exists("Search",$param) and $param["Search"] !== null) {
            $this->Search = [];
            foreach ($param["Search"] as $key => $value){
                $obj = new ConnectionEndpoint();
                $obj->deserialize($value);
                array_push($this->Search, $obj);
            }
        }

        if (array_key_exists("Analysis",$param) and $param["Analysis"] !== null) {
            $this->Analysis = [];
            foreach ($param["Analysis"] as $key => $value){
                $obj = new ConnectionEndpoint();
                $obj->deserialize($value);
                array_push($this->Analysis, $obj);
            }
        }

        if (array_key_exists("WideTable",$param) and $param["WideTable"] !== null) {
            $this->WideTable = [];
            foreach ($param["WideTable"] as $key => $value){
                $obj = new ConnectionEndpoint();
                $obj->deserialize($value);
                array_push($this->WideTable, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
