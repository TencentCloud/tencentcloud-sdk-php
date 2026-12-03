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
 * DescribeEvaluationModelInfoList返回参数结构体
 *
 * @method integer getTotalCount() 获取BY_SUPPLIER 模式按供应商计数，BY_MODEL 模式按模型记录计数
 * @method void setTotalCount(integer $TotalCount) 设置BY_SUPPLIER 模式按供应商计数，BY_MODEL 模式按模型记录计数
 * @method array getSupplierList() 获取供应商视图；仅在 BY_SUPPLIER 模式返回；AuthorizationHTTPHeader.Value 永不返回
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSupplierList(array $SupplierList) 设置供应商视图；仅在 BY_SUPPLIER 模式返回；AuthorizationHTTPHeader.Value 永不返回
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getModelList() 获取模型视图；仅在 BY_MODEL 模式返回
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModelList(array $ModelList) 设置模型视图；仅在 BY_MODEL 模式返回
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getGPUTypeHistoryList() 获取当前项目历史录入过的卡型候选，不是固定枚举
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGPUTypeHistoryList(array $GPUTypeHistoryList) 设置当前项目历史录入过的卡型候选，不是固定枚举
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeEvaluationModelInfoListResponse extends AbstractModel
{
    /**
     * @var integer BY_SUPPLIER 模式按供应商计数，BY_MODEL 模式按模型记录计数
     */
    public $TotalCount;

    /**
     * @var array 供应商视图；仅在 BY_SUPPLIER 模式返回；AuthorizationHTTPHeader.Value 永不返回
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SupplierList;

    /**
     * @var array 模型视图；仅在 BY_MODEL 模式返回
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModelList;

    /**
     * @var array 当前项目历史录入过的卡型候选，不是固定枚举
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GPUTypeHistoryList;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $TotalCount BY_SUPPLIER 模式按供应商计数，BY_MODEL 模式按模型记录计数
     * @param array $SupplierList 供应商视图；仅在 BY_SUPPLIER 模式返回；AuthorizationHTTPHeader.Value 永不返回
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ModelList 模型视图；仅在 BY_MODEL 模式返回
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $GPUTypeHistoryList 当前项目历史录入过的卡型候选，不是固定枚举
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
        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("SupplierList",$param) and $param["SupplierList"] !== null) {
            $this->SupplierList = [];
            foreach ($param["SupplierList"] as $key => $value){
                $obj = new Supplier();
                $obj->deserialize($value);
                array_push($this->SupplierList, $obj);
            }
        }

        if (array_key_exists("ModelList",$param) and $param["ModelList"] !== null) {
            $this->ModelList = [];
            foreach ($param["ModelList"] as $key => $value){
                $obj = new EvaluationModelView();
                $obj->deserialize($value);
                array_push($this->ModelList, $obj);
            }
        }

        if (array_key_exists("GPUTypeHistoryList",$param) and $param["GPUTypeHistoryList"] !== null) {
            $this->GPUTypeHistoryList = $param["GPUTypeHistoryList"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
