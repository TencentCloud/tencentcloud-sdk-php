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
 * ListQueries请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间ID，必填</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID，必填</p>
 * @method integer getPageNumber() 获取<p>请求的数据页数，默认值为1，取值大于等于1</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>请求的数据页数，默认值为1，取值大于等于1</p>
 * @method integer getPageSize() 获取<p>每页显示的数据条数，默认值为10，最小值为10，最大值为200</p>
 * @method void setPageSize(integer $PageSize) 设置<p>每页显示的数据条数，默认值为10，最小值为10，最大值为200</p>
 * @method integer getStartUpdateTime() 获取<p>要查询的起始更新时间戳(毫秒)，可选</p>
 * @method void setStartUpdateTime(integer $StartUpdateTime) 设置<p>要查询的起始更新时间戳(毫秒)，可选</p>
 */
class ListQueriesRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间ID，必填</p>
     */
    public $WorkspaceId;

    /**
     * @var integer <p>请求的数据页数，默认值为1，取值大于等于1</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>每页显示的数据条数，默认值为10，最小值为10，最大值为200</p>
     */
    public $PageSize;

    /**
     * @var integer <p>要查询的起始更新时间戳(毫秒)，可选</p>
     */
    public $StartUpdateTime;

    /**
     * @param string $WorkspaceId <p>工作空间ID，必填</p>
     * @param integer $PageNumber <p>请求的数据页数，默认值为1，取值大于等于1</p>
     * @param integer $PageSize <p>每页显示的数据条数，默认值为10，最小值为10，最大值为200</p>
     * @param integer $StartUpdateTime <p>要查询的起始更新时间戳(毫秒)，可选</p>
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

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("StartUpdateTime",$param) and $param["StartUpdateTime"] !== null) {
            $this->StartUpdateTime = $param["StartUpdateTime"];
        }
    }
}
