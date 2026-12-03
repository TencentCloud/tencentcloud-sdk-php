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
namespace TencentCloud\Mna\V20210119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetGroupDetail请求参数结构体
 *
 * @method string getGroupId() 获取<p>分组ID</p>
 * @method void setGroupId(string $GroupId) 设置<p>分组ID</p>
 * @method integer getPageSize() 获取<p>每页显示记录数。PageSize、PageNumber值均为-1 时，按照1页无限制条数匹配所有设备</p>
 * @method void setPageSize(integer $PageSize) 设置<p>每页显示记录数。PageSize、PageNumber值均为-1 时，按照1页无限制条数匹配所有设备</p>
 * @method integer getPageNumber() 获取<p>页码。PageSize、PageNumber值均为-1 时，按照1页无限制条数匹配所有设备</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>页码。PageSize、PageNumber值均为-1 时，按照1页无限制条数匹配所有设备</p>
 * @method string getKeyWord() 获取<p>搜索关键字</p>
 * @method void setKeyWord(string $KeyWord) 设置<p>搜索关键字</p>
 */
class GetGroupDetailRequest extends AbstractModel
{
    /**
     * @var string <p>分组ID</p>
     */
    public $GroupId;

    /**
     * @var integer <p>每页显示记录数。PageSize、PageNumber值均为-1 时，按照1页无限制条数匹配所有设备</p>
     */
    public $PageSize;

    /**
     * @var integer <p>页码。PageSize、PageNumber值均为-1 时，按照1页无限制条数匹配所有设备</p>
     */
    public $PageNumber;

    /**
     * @var string <p>搜索关键字</p>
     */
    public $KeyWord;

    /**
     * @param string $GroupId <p>分组ID</p>
     * @param integer $PageSize <p>每页显示记录数。PageSize、PageNumber值均为-1 时，按照1页无限制条数匹配所有设备</p>
     * @param integer $PageNumber <p>页码。PageSize、PageNumber值均为-1 时，按照1页无限制条数匹配所有设备</p>
     * @param string $KeyWord <p>搜索关键字</p>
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
        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("KeyWord",$param) and $param["KeyWord"] !== null) {
            $this->KeyWord = $param["KeyWord"];
        }
    }
}
