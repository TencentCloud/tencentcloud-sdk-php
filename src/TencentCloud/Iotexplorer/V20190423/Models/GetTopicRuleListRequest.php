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
namespace TencentCloud\Iotexplorer\V20190423\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetTopicRuleList请求参数结构体
 *
 * @method integer getPageNum() 获取<p>请求的页数</p>
 * @method void setPageNum(integer $PageNum) 设置<p>请求的页数</p>
 * @method integer getPageSize() 获取<p>分页的大小</p>
 * @method void setPageSize(integer $PageSize) 设置<p>分页的大小</p>
 * @method string getInstanceId() 获取<p>实例id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例id</p>
 */
class GetTopicRuleListRequest extends AbstractModel
{
    /**
     * @var integer <p>请求的页数</p>
     */
    public $PageNum;

    /**
     * @var integer <p>分页的大小</p>
     */
    public $PageSize;

    /**
     * @var string <p>实例id</p>
     */
    public $InstanceId;

    /**
     * @param integer $PageNum <p>请求的页数</p>
     * @param integer $PageSize <p>分页的大小</p>
     * @param string $InstanceId <p>实例id</p>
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
        if (array_key_exists("PageNum",$param) and $param["PageNum"] !== null) {
            $this->PageNum = $param["PageNum"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }
    }
}
