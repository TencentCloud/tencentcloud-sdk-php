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
namespace TencentCloud\Oceanus\V20190422\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeJobSavepoint请求参数结构体
 *
 * @method string getJobId() 获取<p>作业 SerialId</p>
 * @method void setJobId(string $JobId) 设置<p>作业 SerialId</p>
 * @method integer getLimit() 获取<p>分页参数，单页总数</p>
 * @method void setLimit(integer $Limit) 设置<p>分页参数，单页总数</p>
 * @method integer getOffset() 获取<p>分页参数，偏移量</p>
 * @method void setOffset(integer $Offset) 设置<p>分页参数，偏移量</p>
 * @method string getWorkSpaceId() 获取<p>工作空间 SerialId</p>
 * @method void setWorkSpaceId(string $WorkSpaceId) 设置<p>工作空间 SerialId</p>
 * @method array getRecordTypes() 获取<p>2 是checkpoint<br>1 是触发savepoint<br>3 停止触发的savepoint</p>
 * @method void setRecordTypes(array $RecordTypes) 设置<p>2 是checkpoint<br>1 是触发savepoint<br>3 停止触发的savepoint</p>
 * @method string getJobInstanceSerialId() 获取<p>实例id</p>
 * @method void setJobInstanceSerialId(string $JobInstanceSerialId) 设置<p>实例id</p>
 */
class DescribeJobSavepointRequest extends AbstractModel
{
    /**
     * @var string <p>作业 SerialId</p>
     */
    public $JobId;

    /**
     * @var integer <p>分页参数，单页总数</p>
     */
    public $Limit;

    /**
     * @var integer <p>分页参数，偏移量</p>
     */
    public $Offset;

    /**
     * @var string <p>工作空间 SerialId</p>
     */
    public $WorkSpaceId;

    /**
     * @var array <p>2 是checkpoint<br>1 是触发savepoint<br>3 停止触发的savepoint</p>
     */
    public $RecordTypes;

    /**
     * @var string <p>实例id</p>
     */
    public $JobInstanceSerialId;

    /**
     * @param string $JobId <p>作业 SerialId</p>
     * @param integer $Limit <p>分页参数，单页总数</p>
     * @param integer $Offset <p>分页参数，偏移量</p>
     * @param string $WorkSpaceId <p>工作空间 SerialId</p>
     * @param array $RecordTypes <p>2 是checkpoint<br>1 是触发savepoint<br>3 停止触发的savepoint</p>
     * @param string $JobInstanceSerialId <p>实例id</p>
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
        if (array_key_exists("JobId",$param) and $param["JobId"] !== null) {
            $this->JobId = $param["JobId"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("WorkSpaceId",$param) and $param["WorkSpaceId"] !== null) {
            $this->WorkSpaceId = $param["WorkSpaceId"];
        }

        if (array_key_exists("RecordTypes",$param) and $param["RecordTypes"] !== null) {
            $this->RecordTypes = $param["RecordTypes"];
        }

        if (array_key_exists("JobInstanceSerialId",$param) and $param["JobInstanceSerialId"] !== null) {
            $this->JobInstanceSerialId = $param["JobInstanceSerialId"];
        }
    }
}
