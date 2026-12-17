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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 创建计算资源返回结果
 *
 * @method string getResourceId() 获取[已废弃，请使用 ComputeResourceId] 创建成功返回的计算资源 ID；与 ComputeResourceId 双写同值
 * @method void setResourceId(string $ResourceId) 设置[已废弃，请使用 ComputeResourceId] 创建成功返回的计算资源 ID；与 ComputeResourceId 双写同值
 * @method string getComputeResourceId() 获取创建成功返回的计算资源 ID（规范命名，替代已废弃的 ResourceId）；与 ResourceId 双写同值
 * @method void setComputeResourceId(string $ComputeResourceId) 设置创建成功返回的计算资源 ID（规范命名，替代已废弃的 ResourceId）；与 ResourceId 双写同值
 */
class CreateComputeRsp extends AbstractModel
{
    /**
     * @var string [已废弃，请使用 ComputeResourceId] 创建成功返回的计算资源 ID；与 ComputeResourceId 双写同值
     */
    public $ResourceId;

    /**
     * @var string 创建成功返回的计算资源 ID（规范命名，替代已废弃的 ResourceId）；与 ResourceId 双写同值
     */
    public $ComputeResourceId;

    /**
     * @param string $ResourceId [已废弃，请使用 ComputeResourceId] 创建成功返回的计算资源 ID；与 ComputeResourceId 双写同值
     * @param string $ComputeResourceId 创建成功返回的计算资源 ID（规范命名，替代已废弃的 ResourceId）；与 ResourceId 双写同值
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
        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ComputeResourceId",$param) and $param["ComputeResourceId"] !== null) {
            $this->ComputeResourceId = $param["ComputeResourceId"];
        }
    }
}
