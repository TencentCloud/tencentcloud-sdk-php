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
namespace TencentCloud\Ioa\V20220601\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 查询文件检测结果响应数据
 *
 * @method string getFileMd5() 获取提交任务时的文件md5
 * @method void setFileMd5(string $FileMd5) 设置提交任务时的文件md5
 * @method string getFileName() 获取提交任务时的文件名
 * @method void setFileName(string $FileName) 设置提交任务时的文件名
 * @method integer getStatus() 获取检测执行状态：0未执行 1等待执行 2执行中 3执行失败 4执行完成 
 * @method void setStatus(integer $Status) 设置检测执行状态：0未执行 1等待执行 2执行中 3执行失败 4执行完成 
 * @method string getDetectResult() 获取<p>FileAbstract:文件摘要<br>    FileAttr:文件属性<br>    FileCategory:命中分级分类 array<br>    FileContent:命中信息json(array)<br>                RuleId:规则Id<br>                RuleName:规则名称<br>                RuleLevel:规则等级<br>                Hits：命中词库内容<br>                    LibraryId：词库Id<br>                    LibraryType:词库类型<br>                    LibraryName:词库名称<br>                    Attribute: 命中属性 doc.Content文件内容|doc.FileSize文件大小|doc.Name文件名|doc.Type文件类型<br>                    String  待匹配内容<br>                    Content 命中内容<br>                HitsTotal 规则命中次数<br>    FileMd5 文件MD5<br>    FileName 文件名<br>    FileSize 文件大小<br>    FileType 文件后缀<br>    FileTypeName 文件类型名称<br>    FinalDataLevel 命中最高等级<br>    NodeId 节点唯一Id<br>    NodeIp 节点IP<br>    NodeName 节点名称<br>    OperateTime 文件操作时间<br>    Url 文件下载Url</p>
 * @method void setDetectResult(string $DetectResult) 设置<p>FileAbstract:文件摘要<br>    FileAttr:文件属性<br>    FileCategory:命中分级分类 array<br>    FileContent:命中信息json(array)<br>                RuleId:规则Id<br>                RuleName:规则名称<br>                RuleLevel:规则等级<br>                Hits：命中词库内容<br>                    LibraryId：词库Id<br>                    LibraryType:词库类型<br>                    LibraryName:词库名称<br>                    Attribute: 命中属性 doc.Content文件内容|doc.FileSize文件大小|doc.Name文件名|doc.Type文件类型<br>                    String  待匹配内容<br>                    Content 命中内容<br>                HitsTotal 规则命中次数<br>    FileMd5 文件MD5<br>    FileName 文件名<br>    FileSize 文件大小<br>    FileType 文件后缀<br>    FileTypeName 文件类型名称<br>    FinalDataLevel 命中最高等级<br>    NodeId 节点唯一Id<br>    NodeIp 节点IP<br>    NodeName 节点名称<br>    OperateTime 文件操作时间<br>    Url 文件下载Url</p>
 * @method string getMessage() 获取检测执行状态描述
 * @method void setMessage(string $Message) 设置检测执行状态描述
 */
class DescribeDLPFileDetectTaskResult extends AbstractModel
{
    /**
     * @var string 提交任务时的文件md5
     */
    public $FileMd5;

    /**
     * @var string 提交任务时的文件名
     */
    public $FileName;

    /**
     * @var integer 检测执行状态：0未执行 1等待执行 2执行中 3执行失败 4执行完成 
     */
    public $Status;

    /**
     * @var string <p>FileAbstract:文件摘要<br>    FileAttr:文件属性<br>    FileCategory:命中分级分类 array<br>    FileContent:命中信息json(array)<br>                RuleId:规则Id<br>                RuleName:规则名称<br>                RuleLevel:规则等级<br>                Hits：命中词库内容<br>                    LibraryId：词库Id<br>                    LibraryType:词库类型<br>                    LibraryName:词库名称<br>                    Attribute: 命中属性 doc.Content文件内容|doc.FileSize文件大小|doc.Name文件名|doc.Type文件类型<br>                    String  待匹配内容<br>                    Content 命中内容<br>                HitsTotal 规则命中次数<br>    FileMd5 文件MD5<br>    FileName 文件名<br>    FileSize 文件大小<br>    FileType 文件后缀<br>    FileTypeName 文件类型名称<br>    FinalDataLevel 命中最高等级<br>    NodeId 节点唯一Id<br>    NodeIp 节点IP<br>    NodeName 节点名称<br>    OperateTime 文件操作时间<br>    Url 文件下载Url</p>
     */
    public $DetectResult;

    /**
     * @var string 检测执行状态描述
     */
    public $Message;

    /**
     * @param string $FileMd5 提交任务时的文件md5
     * @param string $FileName 提交任务时的文件名
     * @param integer $Status 检测执行状态：0未执行 1等待执行 2执行中 3执行失败 4执行完成 
     * @param string $DetectResult <p>FileAbstract:文件摘要<br>    FileAttr:文件属性<br>    FileCategory:命中分级分类 array<br>    FileContent:命中信息json(array)<br>                RuleId:规则Id<br>                RuleName:规则名称<br>                RuleLevel:规则等级<br>                Hits：命中词库内容<br>                    LibraryId：词库Id<br>                    LibraryType:词库类型<br>                    LibraryName:词库名称<br>                    Attribute: 命中属性 doc.Content文件内容|doc.FileSize文件大小|doc.Name文件名|doc.Type文件类型<br>                    String  待匹配内容<br>                    Content 命中内容<br>                HitsTotal 规则命中次数<br>    FileMd5 文件MD5<br>    FileName 文件名<br>    FileSize 文件大小<br>    FileType 文件后缀<br>    FileTypeName 文件类型名称<br>    FinalDataLevel 命中最高等级<br>    NodeId 节点唯一Id<br>    NodeIp 节点IP<br>    NodeName 节点名称<br>    OperateTime 文件操作时间<br>    Url 文件下载Url</p>
     * @param string $Message 检测执行状态描述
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
        if (array_key_exists("FileMd5",$param) and $param["FileMd5"] !== null) {
            $this->FileMd5 = $param["FileMd5"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("DetectResult",$param) and $param["DetectResult"] !== null) {
            $this->DetectResult = $param["DetectResult"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }
    }
}
