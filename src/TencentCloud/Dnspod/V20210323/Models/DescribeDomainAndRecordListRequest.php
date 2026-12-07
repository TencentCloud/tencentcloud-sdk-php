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
namespace TencentCloud\Dnspod\V20210323\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeDomainAndRecordList请求参数结构体
 *
 * @method string getAllDomain() 获取<p>搜索所有域名。AllDomain、GroupIdList、DomainList、DomainIdList 参数传任一个即可。优先级为：AllDomain &gt; GroupIdList  &gt; DomainList &gt; DomainIdList。</p>
 * @method void setAllDomain(string $AllDomain) 设置<p>搜索所有域名。AllDomain、GroupIdList、DomainList、DomainIdList 参数传任一个即可。优先级为：AllDomain &gt; GroupIdList  &gt; DomainList &gt; DomainIdList。</p>
 * @method array getDomainList() 获取<p>要搜索的域名列表。</p>
 * @method void setDomainList(array $DomainList) 设置<p>要搜索的域名列表。</p>
 * @method array getDomainIdList() 获取<p>要搜索的域名 ID 列表。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56173">DescribeDomain</a></p>
 * @method void setDomainIdList(array $DomainIdList) 设置<p>要搜索的域名 ID 列表。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56173">DescribeDomain</a></p>
 * @method array getGroupIdList() 获取<p>要搜索的域名分组 ID 列表。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/80523">DescribeDomainGroupList</a></p>
 * @method void setGroupIdList(array $GroupIdList) 设置<p>要搜索的域名分组 ID 列表。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/80523">DescribeDomainGroupList</a></p>
 * @method string getRecordType() 获取<p>记录类型筛选</p>
 * @method void setRecordType(string $RecordType) 设置<p>记录类型筛选</p>
 * @method string getSubKeyword() 获取<p>子域名筛选</p>
 * @method void setSubKeyword(string $SubKeyword) 设置<p>子域名筛选</p>
 * @method string getValueKeyword() 获取<p>记录值筛选</p>
 * @method void setValueKeyword(string $ValueKeyword) 设置<p>记录值筛选</p>
 * @method string getArea() 获取<p>线路筛选</p>
 * @method void setArea(string $Area) 设置<p>线路筛选</p>
 * @method string getRemark() 获取<p>备注筛选</p>
 * @method void setRemark(string $Remark) 设置<p>备注筛选</p>
 * @method string getEnabled() 获取<p>记录状态筛选<br>1：正常<br>0：暂停</p>
 * @method void setEnabled(string $Enabled) 设置<p>记录状态筛选<br>1：正常<br>0：暂停</p>
 */
class DescribeDomainAndRecordListRequest extends AbstractModel
{
    /**
     * @var string <p>搜索所有域名。AllDomain、GroupIdList、DomainList、DomainIdList 参数传任一个即可。优先级为：AllDomain &gt; GroupIdList  &gt; DomainList &gt; DomainIdList。</p>
     */
    public $AllDomain;

    /**
     * @var array <p>要搜索的域名列表。</p>
     */
    public $DomainList;

    /**
     * @var array <p>要搜索的域名 ID 列表。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56173">DescribeDomain</a></p>
     */
    public $DomainIdList;

    /**
     * @var array <p>要搜索的域名分组 ID 列表。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/80523">DescribeDomainGroupList</a></p>
     */
    public $GroupIdList;

    /**
     * @var string <p>记录类型筛选</p>
     */
    public $RecordType;

    /**
     * @var string <p>子域名筛选</p>
     */
    public $SubKeyword;

    /**
     * @var string <p>记录值筛选</p>
     */
    public $ValueKeyword;

    /**
     * @var string <p>线路筛选</p>
     */
    public $Area;

    /**
     * @var string <p>备注筛选</p>
     */
    public $Remark;

    /**
     * @var string <p>记录状态筛选<br>1：正常<br>0：暂停</p>
     */
    public $Enabled;

    /**
     * @param string $AllDomain <p>搜索所有域名。AllDomain、GroupIdList、DomainList、DomainIdList 参数传任一个即可。优先级为：AllDomain &gt; GroupIdList  &gt; DomainList &gt; DomainIdList。</p>
     * @param array $DomainList <p>要搜索的域名列表。</p>
     * @param array $DomainIdList <p>要搜索的域名 ID 列表。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56173">DescribeDomain</a></p>
     * @param array $GroupIdList <p>要搜索的域名分组 ID 列表。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/80523">DescribeDomainGroupList</a></p>
     * @param string $RecordType <p>记录类型筛选</p>
     * @param string $SubKeyword <p>子域名筛选</p>
     * @param string $ValueKeyword <p>记录值筛选</p>
     * @param string $Area <p>线路筛选</p>
     * @param string $Remark <p>备注筛选</p>
     * @param string $Enabled <p>记录状态筛选<br>1：正常<br>0：暂停</p>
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
        if (array_key_exists("AllDomain",$param) and $param["AllDomain"] !== null) {
            $this->AllDomain = $param["AllDomain"];
        }

        if (array_key_exists("DomainList",$param) and $param["DomainList"] !== null) {
            $this->DomainList = $param["DomainList"];
        }

        if (array_key_exists("DomainIdList",$param) and $param["DomainIdList"] !== null) {
            $this->DomainIdList = $param["DomainIdList"];
        }

        if (array_key_exists("GroupIdList",$param) and $param["GroupIdList"] !== null) {
            $this->GroupIdList = $param["GroupIdList"];
        }

        if (array_key_exists("RecordType",$param) and $param["RecordType"] !== null) {
            $this->RecordType = $param["RecordType"];
        }

        if (array_key_exists("SubKeyword",$param) and $param["SubKeyword"] !== null) {
            $this->SubKeyword = $param["SubKeyword"];
        }

        if (array_key_exists("ValueKeyword",$param) and $param["ValueKeyword"] !== null) {
            $this->ValueKeyword = $param["ValueKeyword"];
        }

        if (array_key_exists("Area",$param) and $param["Area"] !== null) {
            $this->Area = $param["Area"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }
    }
}
