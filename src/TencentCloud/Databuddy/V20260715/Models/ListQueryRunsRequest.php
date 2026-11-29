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
 * ListQueryRuns请求参数结构体
 *
 * @method string getQueryId() 获取<p>SQL脚本ID，必填。来源：CreateQuery / ListQueries 接口返回的 QueryId</p>
 * @method void setQueryId(string $QueryId) 设置<p>SQL脚本ID，必填。来源：CreateQuery / ListQueries 接口返回的 QueryId</p>
 * @method string getWorkspaceId() 获取<p>工作空间ID，必填</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID，必填</p>
 * @method integer getEndTime() 获取<p>结束时间戳(毫秒)，可选</p>
 * @method void setEndTime(integer $EndTime) 设置<p>结束时间戳(毫秒)，可选</p>
 * @method integer getPageNumber() 获取<p>请求的数据页数，默认值为1，取值大于等于1</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>请求的数据页数，默认值为1，取值大于等于1</p>
 * @method integer getPageSize() 获取<p>每页显示的数据条数，默认值为10，最小值为10，最大值为200</p>
 * @method void setPageSize(integer $PageSize) 设置<p>每页显示的数据条数，默认值为10，最小值为10，最大值为200</p>
 * @method array getRunIds() 获取<p>运行记录ID列表，可选（不传返回全部）来源：ListQueryRuns 接口返回的 RunId</p>
 * @method void setRunIds(array $RunIds) 设置<p>运行记录ID列表，可选（不传返回全部）来源：ListQueryRuns 接口返回的 RunId</p>
 * @method integer getStartTime() 获取<p>起始时间戳(毫秒)，可选，默认查询近30天</p>
 * @method void setStartTime(integer $StartTime) 设置<p>起始时间戳(毫秒)，可选，默认查询近30天</p>
 * @method string getVersionId() 获取<p>SQL脚本版本ID，获取指定版本下的运行记录，可选。来源：ListCodeFileVersions 接口返回的 VersionId。不传则读取最新版本</p>
 * @method void setVersionId(string $VersionId) 设置<p>SQL脚本版本ID，获取指定版本下的运行记录，可选。来源：ListCodeFileVersions 接口返回的 VersionId。不传则读取最新版本</p>
 */
class ListQueryRunsRequest extends AbstractModel
{
    /**
     * @var string <p>SQL脚本ID，必填。来源：CreateQuery / ListQueries 接口返回的 QueryId</p>
     */
    public $QueryId;

    /**
     * @var string <p>工作空间ID，必填</p>
     */
    public $WorkspaceId;

    /**
     * @var integer <p>结束时间戳(毫秒)，可选</p>
     */
    public $EndTime;

    /**
     * @var integer <p>请求的数据页数，默认值为1，取值大于等于1</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>每页显示的数据条数，默认值为10，最小值为10，最大值为200</p>
     */
    public $PageSize;

    /**
     * @var array <p>运行记录ID列表，可选（不传返回全部）来源：ListQueryRuns 接口返回的 RunId</p>
     */
    public $RunIds;

    /**
     * @var integer <p>起始时间戳(毫秒)，可选，默认查询近30天</p>
     */
    public $StartTime;

    /**
     * @var string <p>SQL脚本版本ID，获取指定版本下的运行记录，可选。来源：ListCodeFileVersions 接口返回的 VersionId。不传则读取最新版本</p>
     */
    public $VersionId;

    /**
     * @param string $QueryId <p>SQL脚本ID，必填。来源：CreateQuery / ListQueries 接口返回的 QueryId</p>
     * @param string $WorkspaceId <p>工作空间ID，必填</p>
     * @param integer $EndTime <p>结束时间戳(毫秒)，可选</p>
     * @param integer $PageNumber <p>请求的数据页数，默认值为1，取值大于等于1</p>
     * @param integer $PageSize <p>每页显示的数据条数，默认值为10，最小值为10，最大值为200</p>
     * @param array $RunIds <p>运行记录ID列表，可选（不传返回全部）来源：ListQueryRuns 接口返回的 RunId</p>
     * @param integer $StartTime <p>起始时间戳(毫秒)，可选，默认查询近30天</p>
     * @param string $VersionId <p>SQL脚本版本ID，获取指定版本下的运行记录，可选。来源：ListCodeFileVersions 接口返回的 VersionId。不传则读取最新版本</p>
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
        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("RunIds",$param) and $param["RunIds"] !== null) {
            $this->RunIds = $param["RunIds"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }
    }
}
