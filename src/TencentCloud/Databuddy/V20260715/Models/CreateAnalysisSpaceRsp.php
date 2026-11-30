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
 * 创建分析空间响应（仅返回 Key，详情请调 GetAnalysisSpace）
 *
 * @method string getAnalysisSpaceId() 获取新建分析空间唯一标识。请保存该值，用于后续 GetAnalysisSpace、UpdateAnalysisSpace、DeleteAnalysisSpace 及资源绑定相关接口。
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) 设置新建分析空间唯一标识。请保存该值，用于后续 GetAnalysisSpace、UpdateAnalysisSpace、DeleteAnalysisSpace 及资源绑定相关接口。
 * @method string getPrepareStatus() 获取<p>数据资产准备状态：同步执行时为 READY，后台准备时为 PREPARING</p>
 * @method void setPrepareStatus(string $PrepareStatus) 设置<p>数据资产准备状态：同步执行时为 READY，后台准备时为 PREPARING</p>
 */
class CreateAnalysisSpaceRsp extends AbstractModel
{
    /**
     * @var string 新建分析空间唯一标识。请保存该值，用于后续 GetAnalysisSpace、UpdateAnalysisSpace、DeleteAnalysisSpace 及资源绑定相关接口。
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>数据资产准备状态：同步执行时为 READY，后台准备时为 PREPARING</p>
     */
    public $PrepareStatus;

    /**
     * @param string $AnalysisSpaceId 新建分析空间唯一标识。请保存该值，用于后续 GetAnalysisSpace、UpdateAnalysisSpace、DeleteAnalysisSpace 及资源绑定相关接口。
     * @param string $PrepareStatus <p>数据资产准备状态：同步执行时为 READY，后台准备时为 PREPARING</p>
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
        if (array_key_exists("AnalysisSpaceId",$param) and $param["AnalysisSpaceId"] !== null) {
            $this->AnalysisSpaceId = $param["AnalysisSpaceId"];
        }

        if (array_key_exists("PrepareStatus",$param) and $param["PrepareStatus"] !== null) {
            $this->PrepareStatus = $param["PrepareStatus"];
        }
    }
}
