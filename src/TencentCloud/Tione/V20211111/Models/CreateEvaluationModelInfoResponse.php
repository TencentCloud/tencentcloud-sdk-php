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
 * CreateEvaluationModelInfo返回参数结构体
 *
 * @method string getSupplierId() 获取新建的供应商 ID
 * @method void setSupplierId(string $SupplierId) 设置新建的供应商 ID
 * @method array getModelInfoIds() 获取新建的模型 ID 列表，顺序与请求的 ModelInfoList 一致
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModelInfoIds(array $ModelInfoIds) 设置新建的模型 ID 列表，顺序与请求的 ModelInfoList 一致
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class CreateEvaluationModelInfoResponse extends AbstractModel
{
    /**
     * @var string 新建的供应商 ID
     */
    public $SupplierId;

    /**
     * @var array 新建的模型 ID 列表，顺序与请求的 ModelInfoList 一致
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModelInfoIds;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $SupplierId 新建的供应商 ID
     * @param array $ModelInfoIds 新建的模型 ID 列表，顺序与请求的 ModelInfoList 一致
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
        if (array_key_exists("SupplierId",$param) and $param["SupplierId"] !== null) {
            $this->SupplierId = $param["SupplierId"];
        }

        if (array_key_exists("ModelInfoIds",$param) and $param["ModelInfoIds"] !== null) {
            $this->ModelInfoIds = $param["ModelInfoIds"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
