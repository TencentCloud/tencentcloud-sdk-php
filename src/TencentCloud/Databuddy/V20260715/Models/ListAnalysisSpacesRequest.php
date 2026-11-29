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
 * ListAnalysisSpaces请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
 * @method integer getSpaceType() 获取<p>分析空间类型过滤，枚举值：1=普通空间（默认），2=临时分析空间；null/0 视为 1</p>
 * @method void setSpaceType(integer $SpaceType) 设置<p>分析空间类型过滤，枚举值：1=普通空间（默认），2=临时分析空间；null/0 视为 1</p>
 * @method integer getPageNumber() 获取<p>页码，从 1 开始；未传默认 1，显式传入必须大于等于 1。</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>页码，从 1 开始；未传默认 1，显式传入必须大于等于 1。</p>
 * @method integer getPageSize() 获取<p>每页数量；未传默认 10，显式传入必须在 10 到 200 之间。</p>
 * @method void setPageSize(integer $PageSize) 设置<p>每页数量；未传默认 10，显式传入必须在 10 到 200 之间。</p>
 * @method string getKeyword() 获取<p>名称关键字</p>
 * @method void setKeyword(string $Keyword) 设置<p>名称关键字</p>
 * @method array getAnalysisSpaceIds() 获取<p>分析空间id列表（通过listAnalysisSpace接口获取）</p>
 * @method void setAnalysisSpaceIds(array $AnalysisSpaceIds) 设置<p>分析空间id列表（通过listAnalysisSpace接口获取）</p>
 * @method integer getStartUpdateTime() 获取<p>起始更新时间，毫秒时间戳</p>
 * @method void setStartUpdateTime(integer $StartUpdateTime) 设置<p>起始更新时间，毫秒时间戳</p>
 */
class ListAnalysisSpacesRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
     */
    public $WorkspaceId;

    /**
     * @var integer <p>分析空间类型过滤，枚举值：1=普通空间（默认），2=临时分析空间；null/0 视为 1</p>
     */
    public $SpaceType;

    /**
     * @var integer <p>页码，从 1 开始；未传默认 1，显式传入必须大于等于 1。</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>每页数量；未传默认 10，显式传入必须在 10 到 200 之间。</p>
     */
    public $PageSize;

    /**
     * @var string <p>名称关键字</p>
     */
    public $Keyword;

    /**
     * @var array <p>分析空间id列表（通过listAnalysisSpace接口获取）</p>
     */
    public $AnalysisSpaceIds;

    /**
     * @var integer <p>起始更新时间，毫秒时间戳</p>
     */
    public $StartUpdateTime;

    /**
     * @param string $WorkspaceId <p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
     * @param integer $SpaceType <p>分析空间类型过滤，枚举值：1=普通空间（默认），2=临时分析空间；null/0 视为 1</p>
     * @param integer $PageNumber <p>页码，从 1 开始；未传默认 1，显式传入必须大于等于 1。</p>
     * @param integer $PageSize <p>每页数量；未传默认 10，显式传入必须在 10 到 200 之间。</p>
     * @param string $Keyword <p>名称关键字</p>
     * @param array $AnalysisSpaceIds <p>分析空间id列表（通过listAnalysisSpace接口获取）</p>
     * @param integer $StartUpdateTime <p>起始更新时间，毫秒时间戳</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("SpaceType",$param) and $param["SpaceType"] !== null) {
            $this->SpaceType = $param["SpaceType"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("AnalysisSpaceIds",$param) and $param["AnalysisSpaceIds"] !== null) {
            $this->AnalysisSpaceIds = $param["AnalysisSpaceIds"];
        }

        if (array_key_exists("StartUpdateTime",$param) and $param["StartUpdateTime"] !== null) {
            $this->StartUpdateTime = $param["StartUpdateTime"];
        }
    }
}
