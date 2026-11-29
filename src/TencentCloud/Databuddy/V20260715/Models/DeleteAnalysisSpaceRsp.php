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
 * 删除分析空间响应
 *
 * @method string getAnalysisSpaceId() 获取已删除的分析空间唯一标识，与请求中的 AnalysisSpaceId 一致。
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) 设置已删除的分析空间唯一标识，与请求中的 AnalysisSpaceId 一致。
 * @method boolean getStatus() 获取是否删除成功
 * @method void setStatus(boolean $Status) 设置是否删除成功
 */
class DeleteAnalysisSpaceRsp extends AbstractModel
{
    /**
     * @var string 已删除的分析空间唯一标识，与请求中的 AnalysisSpaceId 一致。
     */
    public $AnalysisSpaceId;

    /**
     * @var boolean 是否删除成功
     */
    public $Status;

    /**
     * @param string $AnalysisSpaceId 已删除的分析空间唯一标识，与请求中的 AnalysisSpaceId 一致。
     * @param boolean $Status 是否删除成功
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
