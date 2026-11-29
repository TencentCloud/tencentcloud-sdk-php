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
 * 更新分析空间响应
 *
 * @method string getAnalysisSpaceId() 获取已更新的分析空间唯一标识，与请求中的 AnalysisSpaceId 一致。
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) 设置已更新的分析空间唯一标识，与请求中的 AnalysisSpaceId 一致。
 */
class UpdateAnalysisSpaceRsp extends AbstractModel
{
    /**
     * @var string 已更新的分析空间唯一标识，与请求中的 AnalysisSpaceId 一致。
     */
    public $AnalysisSpaceId;

    /**
     * @param string $AnalysisSpaceId 已更新的分析空间唯一标识，与请求中的 AnalysisSpaceId 一致。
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
    }
}
