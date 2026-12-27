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
namespace TencentCloud\Postgres\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateParameterTemplate请求参数结构体
 *
 * @method string getTemplateName() 获取<p>模板名称，长度为1～60个字符，仅支持数字,英文大小写字母、中文以及特殊字符_-./()（）[]+=：:@</p>
 * @method void setTemplateName(string $TemplateName) 设置<p>模板名称，长度为1～60个字符，仅支持数字,英文大小写字母、中文以及特殊字符_-./()（）[]+=：:@</p>
 * @method string getDBMajorVersion() 获取<p>数据库大版本号，例如：11，12，13。可通过<a href="https://cloud.tencent.com/document/api/409/89018">DescribeDBVersions</a>接口获取</p>
 * @method void setDBMajorVersion(string $DBMajorVersion) 设置<p>数据库大版本号，例如：11，12，13。可通过<a href="https://cloud.tencent.com/document/api/409/89018">DescribeDBVersions</a>接口获取</p>
 * @method string getDBEngine() 获取<p>数据库引擎，例如：postgresql，mssql_compatible</p>
 * @method void setDBEngine(string $DBEngine) 设置<p>数据库引擎，例如：postgresql，mssql_compatible</p>
 * @method string getTemplateDescription() 获取<p>参数模板描述，长度为0～60个字符，仅支持数字,英文大小写字母、中文以及特殊字符_-./()（）[]+=：:@</p>
 * @method void setTemplateDescription(string $TemplateDescription) 设置<p>参数模板描述，长度为0～60个字符，仅支持数字,英文大小写字母、中文以及特殊字符_-./()（）[]+=：:@</p>
 * @method string getSourceTemplateId() 获取<p>复制已有模板时传入源模板 ID。与 <code>SourceInstanceId</code> 互斥，可同时传 <code>ParamList</code> 覆盖源模板中的同名参数。</p>
 * @method void setSourceTemplateId(string $SourceTemplateId) 设置<p>复制已有模板时传入源模板 ID。与 <code>SourceInstanceId</code> 互斥，可同时传 <code>ParamList</code> 覆盖源模板中的同名参数。</p>
 * @method string getSourceInstanceId() 获取<p>从实例另存为模板时传入源实例 ID，并传入公共参数 <code>Region</code>。支持物理机本地盘实例。与 <code>SourceTemplateId</code> 互斥。</p>
 * @method void setSourceInstanceId(string $SourceInstanceId) 设置<p>从实例另存为模板时传入源实例 ID，并传入公共参数 <code>Region</code>。支持物理机本地盘实例。与 <code>SourceTemplateId</code> 互斥。</p>
 * @method array getParamList() 获取<p>创建模板时指定的参数列表。复制模板或从实例另存时，列表中的参数会覆盖来源中的同名参数。每项用 Name 指定参数名，用 ExpectedValue 指定固定值。对于支持公式的参数，也可传入带花括号的公式，或传入空字符串使用平台默认公式。</p>
 * @method void setParamList(array $ParamList) 设置<p>创建模板时指定的参数列表。复制模板或从实例另存时，列表中的参数会覆盖来源中的同名参数。每项用 Name 指定参数名，用 ExpectedValue 指定固定值。对于支持公式的参数，也可传入带花括号的公式，或传入空字符串使用平台默认公式。</p>
 */
class CreateParameterTemplateRequest extends AbstractModel
{
    /**
     * @var string <p>模板名称，长度为1～60个字符，仅支持数字,英文大小写字母、中文以及特殊字符_-./()（）[]+=：:@</p>
     */
    public $TemplateName;

    /**
     * @var string <p>数据库大版本号，例如：11，12，13。可通过<a href="https://cloud.tencent.com/document/api/409/89018">DescribeDBVersions</a>接口获取</p>
     */
    public $DBMajorVersion;

    /**
     * @var string <p>数据库引擎，例如：postgresql，mssql_compatible</p>
     */
    public $DBEngine;

    /**
     * @var string <p>参数模板描述，长度为0～60个字符，仅支持数字,英文大小写字母、中文以及特殊字符_-./()（）[]+=：:@</p>
     */
    public $TemplateDescription;

    /**
     * @var string <p>复制已有模板时传入源模板 ID。与 <code>SourceInstanceId</code> 互斥，可同时传 <code>ParamList</code> 覆盖源模板中的同名参数。</p>
     */
    public $SourceTemplateId;

    /**
     * @var string <p>从实例另存为模板时传入源实例 ID，并传入公共参数 <code>Region</code>。支持物理机本地盘实例。与 <code>SourceTemplateId</code> 互斥。</p>
     */
    public $SourceInstanceId;

    /**
     * @var array <p>创建模板时指定的参数列表。复制模板或从实例另存时，列表中的参数会覆盖来源中的同名参数。每项用 Name 指定参数名，用 ExpectedValue 指定固定值。对于支持公式的参数，也可传入带花括号的公式，或传入空字符串使用平台默认公式。</p>
     */
    public $ParamList;

    /**
     * @param string $TemplateName <p>模板名称，长度为1～60个字符，仅支持数字,英文大小写字母、中文以及特殊字符_-./()（）[]+=：:@</p>
     * @param string $DBMajorVersion <p>数据库大版本号，例如：11，12，13。可通过<a href="https://cloud.tencent.com/document/api/409/89018">DescribeDBVersions</a>接口获取</p>
     * @param string $DBEngine <p>数据库引擎，例如：postgresql，mssql_compatible</p>
     * @param string $TemplateDescription <p>参数模板描述，长度为0～60个字符，仅支持数字,英文大小写字母、中文以及特殊字符_-./()（）[]+=：:@</p>
     * @param string $SourceTemplateId <p>复制已有模板时传入源模板 ID。与 <code>SourceInstanceId</code> 互斥，可同时传 <code>ParamList</code> 覆盖源模板中的同名参数。</p>
     * @param string $SourceInstanceId <p>从实例另存为模板时传入源实例 ID，并传入公共参数 <code>Region</code>。支持物理机本地盘实例。与 <code>SourceTemplateId</code> 互斥。</p>
     * @param array $ParamList <p>创建模板时指定的参数列表。复制模板或从实例另存时，列表中的参数会覆盖来源中的同名参数。每项用 Name 指定参数名，用 ExpectedValue 指定固定值。对于支持公式的参数，也可传入带花括号的公式，或传入空字符串使用平台默认公式。</p>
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
        if (array_key_exists("TemplateName",$param) and $param["TemplateName"] !== null) {
            $this->TemplateName = $param["TemplateName"];
        }

        if (array_key_exists("DBMajorVersion",$param) and $param["DBMajorVersion"] !== null) {
            $this->DBMajorVersion = $param["DBMajorVersion"];
        }

        if (array_key_exists("DBEngine",$param) and $param["DBEngine"] !== null) {
            $this->DBEngine = $param["DBEngine"];
        }

        if (array_key_exists("TemplateDescription",$param) and $param["TemplateDescription"] !== null) {
            $this->TemplateDescription = $param["TemplateDescription"];
        }

        if (array_key_exists("SourceTemplateId",$param) and $param["SourceTemplateId"] !== null) {
            $this->SourceTemplateId = $param["SourceTemplateId"];
        }

        if (array_key_exists("SourceInstanceId",$param) and $param["SourceInstanceId"] !== null) {
            $this->SourceInstanceId = $param["SourceInstanceId"];
        }

        if (array_key_exists("ParamList",$param) and $param["ParamList"] !== null) {
            $this->ParamList = [];
            foreach ($param["ParamList"] as $key => $value){
                $obj = new ParamEntry();
                $obj->deserialize($value);
                array_push($this->ParamList, $obj);
            }
        }
    }
}
